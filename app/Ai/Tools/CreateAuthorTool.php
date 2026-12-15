<?php

namespace App\Ai\Tools;

use App\Models\Author;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;

class CreateAuthorTool implements Tool
{
    public function __construct(
        protected int $userId,
    ) {}

    public function description(): string
    {
        return 'Crea un nuovo autore nel database (oppure restituisce quello già esistente se nome e cognome coincidono), compilando anche nazionalità e anno di nascita.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'first_name' => $schema->string()->description('Nome dell\'autore (obbligatorio, max 60 caratteri).')->required(),
            'last_name' => $schema->string()->description('Cognome dell\'autore (obbligatorio, max 60 caratteri).')->required(),
            'nationality' => $schema->string()->description('Nazionalità in italiano minuscolo, es. "italiana", "inglese", "statunitense".'),
            'birth_year' => $schema->integer()->description('Anno di nascita dell\'autore (es. 1923).'),
        ];
    }

    public function handle(Request $request): string
    {
        $firstName = mb_substr(trim((string) $request['first_name']), 0, 60);
        $lastName = mb_substr(trim((string) $request['last_name']), 0, 60);

        $existing = Author::query()
            ->whereRaw('LOWER(first_name) = ?', [mb_strtolower($firstName)])
            ->whereRaw('LOWER(last_name) = ?', [mb_strtolower($lastName)])
            ->first();

        if ($existing) {
            $updates = [];
            if (empty($existing->nationality) && ! empty($request['nationality'])) {
                $updates['nationality'] = mb_substr(trim((string) $request['nationality']), 0, 40);
            }
            if (empty($existing->birth_year) && ! empty($request['birth_year'])) {
                $updates['birth_year'] = (int) $request['birth_year'];
            }
            if (! empty($updates)) {
                $existing->update($updates);
            }

            return "Autore già presente (ID: {$existing->id}): {$existing->first_name} {$existing->last_name} (Nazionalità: " . ($existing->nationality ?? 'N/D') . ", Anno nascita: " . ($existing->birth_year ?? 'N/D') . ").";
        }

        $author = Author::create([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'nationality' => ! empty($request['nationality']) ? mb_substr(trim((string) $request['nationality']), 0, 40) : null,
            'birth_year' => ! empty($request['birth_year']) ? (int) $request['birth_year'] : null,
        ]);

        return "Autore creato con successo (ID: {$author->id}): {$author->first_name} {$author->last_name} (Nazionalità: " . ($author->nationality ?? 'N/D') . ", Anno nascita: " . ($author->birth_year ?? 'N/D') . ").";
    }
}