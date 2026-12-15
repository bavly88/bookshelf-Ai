<?php

namespace App\Ai\Tools;

use App\Models\Book;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;

class SetBookCoverTool implements Tool
{
    public function __construct(
        protected int $userId,
    ) {}

    public function description(): string
    {
        return 'Imposta o aggiorna l\'immagine di copertina di un libro dell\'utente a partire da un URL HTTP/HTTPS pubblico o da un percorso immagine locale.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'book_id' => $schema->integer()
                ->description('ID numerico del libro da aggiornare (ottienilo prima con SearchBooksTool).')
                ->required(),
            'image_source' => $schema->string()
                ->description('URL completo (http/https) dell\'immagine di copertina oppure percorso locale del file immagine.')
                ->required(),
        ];
    }

    public function handle(Request $request): string
    {
        $book = Book::query()->find((int) $request['book_id']);

        if (! $book) {
            return 'Libro non trovato.';
        }

        if ((int) $book->user_id !== $this->userId) {
            return 'Non puoi modificare la copertina di un libro inserito da un altro utente.';
        }

        $source = trim((string) $request['image_source']);
        if ($source === '') {
            return 'Devi fornire un URL o un percorso immagine valido.';
        }

        [$binaryContent, $extension] = $this->resolveImageBytesAndExtension($source);

        if ($binaryContent === null || $extension === null) {
            return 'Impossibile ottenere un\'immagine valida dalla fonte indicata. Verifica che l\'URL o il file punti a un\'immagine (JPG, PNG, WEBP, GIF).';
        }

        // Limite prudente a 5 MB
        if (strlen($binaryContent) > 5 * 1024 * 1024) {
            return 'L\'immagine supera il limite massimo consentito di 5 MB.';
        }

        $oldCoverPath = $book->cover_path;
        $filename = 'covers/' . Str::uuid() . '.' . $extension;

        if (! Storage::disk('public')->put($filename, $binaryContent)) {
            return 'Errore durante il salvataggio del file di copertina.';
        }

        $book->cover_path = $filename;
        $book->save();

        if ($oldCoverPath && $oldCoverPath !== $filename) {
            Storage::disk('public')->delete($oldCoverPath);
        }

        return "Copertina aggiornata con successo per \"{$book->title}\" (percorso: {$filename}).";
    }

    /**
     * @return array{0: ?string, 1: ?string}
     */
    private function resolveImageBytesAndExtension(string $source): array
    {
        $bytes = null;

        if (preg_match('#^https?://#i', $source)) {
            if (! $this->isSafePublicUrl($source)) {
                return [null, null];
            }

            try {
                $response = Http::timeout(10)
                    ->withHeaders(['User-Agent' => 'BookshelfBot/1.0'])
                    ->get($source);

                if (! $response->successful()) {
                    return [null, null];
                }

                $bytes = $response->body();
            } catch (\Throwable) {
                return [null, null];
            }
        } else {
            if (Storage::disk('public')->exists($source)) {
                $bytes = Storage::disk('public')->get($source);
            } else {
                $realPath = realpath($source);
                if ($realPath && is_file($realPath) && is_readable($realPath)) {
                    $bytes = file_get_contents($realPath) ?: null;
                }
            }
        }

        if (! is_string($bytes) || $bytes === '') {
            return [null, null];
        }

        $info = @getimagesizefromstring($bytes);
        if ($info === false || empty($info['mime'])) {
            return [null, null];
        }

        $extension = match ($info['mime']) {
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            'image/gif'  => 'gif',
            default      => null,
        };

        return [$bytes, $extension];
    }

    private function isSafePublicUrl(string $url): bool
    {
        $host = parse_url($url, PHP_URL_HOST);
        if (! is_string($host) || $host === '') {
            return false;
        }

        $normalizedHost = strtolower(trim($host, '[]'));
        if (in_array($normalizedHost, ['localhost', '127.0.0.1', '0.0.0.0', '::1'], true)) {
            return false;
        }

        $ips = [];
        if (filter_var($normalizedHost, FILTER_VALIDATE_IP)) {
            $ips[] = $normalizedHost;
        } else {
            $resolved = gethostbynamel($normalizedHost);
            if (is_array($resolved)) {
                $ips = array_merge($ips, $resolved);
            }
        }

        foreach ($ips as $ip) {
            if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return false;
            }
        }

        return true;
    }
}