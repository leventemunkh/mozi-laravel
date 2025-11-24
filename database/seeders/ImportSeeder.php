<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Film;
use App\Models\Mozi;
use App\Models\Eloadas;

class ImportSeeder extends Seeder
{
    public function run(): void
    {
        $this->importFilms(storage_path('app/seed-data/film.txt'));
        $this->importMozik(storage_path('app/seed-data/mozi.txt'));
        $this->importEloadasok(storage_path('app/seed-data/eloadas.txt'));
    }

    /** ---------- Közös segédek ---------- */

   protected function parseDelimitedFile(string $path, int $minCols = 2): array
{
    if (!is_file($path)) return [];

    $raw = file_get_contents($path);
    if ($raw === false) return [];

    // BOM levétel
    $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);

    // --- ENCODING NORMALIZÁLÁS UTF-8-ra (iconv) ---
    if (!mb_check_encoding($raw, 'UTF-8')) {
        // Próbálandó kódolásnevek (különféle aliasokkal)
        $candidates = ['CP1250', 'WINDOWS-1250', 'ISO-8859-2', 'ISO8859-2', 'ISO-8859-1', 'ISO8859-1', 'LATIN2', 'LATIN1'];
        $convertedOk = false;
        foreach ($candidates as $enc) {
            $out = @iconv($enc, 'UTF-8//IGNORE', $raw);
            if ($out !== false && mb_check_encoding($out, 'UTF-8')) {
                $raw = $out;
                $convertedOk = true;
                break;
            }
        }
        // ha semmi nem jött be, utolsó próbálkozás:
        if (!$convertedOk) {
            $out = @mb_convert_encoding($raw, 'UTF-8', 'auto');
            if ($out && mb_check_encoding($out, 'UTF-8')) {
                $raw = $out;
            }
        }
    }
    // ----------------------------------------------

    // --------------------------------------

    // Sorvégek normalizálása
    $raw = str_replace(["\r\n", "\r"], "\n", $raw);

    $lines = array_values(array_filter(explode("\n", $raw), fn($l) => trim($l) !== ''));
    if (empty($lines)) return [];

    // Elválasztó autodetekció
    $delims = [",", ";", "\t", "|"];
    $sample = array_slice($lines, 0, min(5, count($lines)));
    $bestDelim = ",";
    $bestScore = -1;
    foreach ($delims as $d) {
        $scores = [];
        foreach ($sample as $s) {
            $cols = str_getcsv($s, $d);
            $scores[] = count($cols);
        }
        $unique = array_unique($scores);
        $score = (count($unique) === 1 ? 1000 : 0) + max($scores);
        if ($score > $bestScore) { $bestScore = $score; $bestDelim = $d; }
    }

    $rows = [];
    foreach ($lines as $line) {
        $cols = array_map('trim', str_getcsv($line, $bestDelim));
        if (count($cols) < $minCols) continue;
        $rows[] = $cols;
    }

    return $rows;
}


    /** ---------- Importálók ---------- */

    protected function importFilms(string $path): void
    {
        $rows = $this->parseDelimitedFile($path, 3);
        if (empty($rows)) return;

        // Header-heurisztika: ha az első sor 2-3. oszlopa nem szám, valószínűleg header
        $start = 0;
        if (isset($rows[0][2]) && !is_numeric($rows[0][2])) {
            $start = 1;
        }

        for ($i = $start; $i < count($rows); $i++) {
            $row = $rows[$i];
            // Várjuk: [id, cim, ev, hossz] vagy [cim, ev, hossz] – kezeld mindkettőt
            if (count($row) >= 4) {
                [$id, $cim, $ev, $hossz] = $row;
                if ($cim === '' || !is_numeric($ev) || !is_numeric($hossz)) continue;

                Film::updateOrCreate(['id' => (int)$id], [
                    'cim' => $cim,
                    'ev' => (int)$ev,
                    'hossz' => (int)$hossz,
                ]);
            } elseif (count($row) >= 3) {
                [$cim, $ev, $hossz] = $row;
                if ($cim === '' || !is_numeric($ev) || !is_numeric($hossz)) continue;

                Film::create([
                    'cim' => $cim,
                    'ev' => (int)$ev,
                    'hossz' => (int)$hossz,
                ]);
            }
        }
    }

    protected function importMozik(string $path): void
    {
        $rows = $this->parseDelimitedFile($path, 3);
        if (empty($rows)) return;

        // Header-heurisztika
        $start = 0;
        if (isset($rows[0][2]) && !is_numeric($rows[0][2]) && isset($rows[0][0]) && !is_numeric($rows[0][0])) {
            $start = 1;
        }

        for ($i = $start; $i < count($rows); $i++) {
            $row = $rows[$i];
            // Várjuk: [id, nev, varos, ferohely] vagy [nev, varos, ferohely]
            if (count($row) >= 4) {
                [$id, $nev, $varos, $ferohely] = $row;
                if ($nev === '' || $varos === '' || !is_numeric($ferohely)) continue;

                Mozi::updateOrCreate(['id' => (int)$id], [
                    'nev' => $nev,
                    'varos' => $varos,
                    'ferohely' => (int)$ferohely,
                ]);
            } elseif (count($row) >= 3) {
                [$nev, $varos, $ferohely] = $row;
                if ($nev === '' || $varos === '' || !is_numeric($ferohely)) continue;

                Mozi::create([
                    'nev' => $nev,
                    'varos' => $varos,
                    'ferohely' => (int)$ferohely,
                ]);
            }
        }
    }

    protected function importEloadasok(string $path): void
    {
        $rows = $this->parseDelimitedFile($path, 3);
        if (empty($rows)) return;

        // Header-heurisztika
        $start = 0;
        if (isset($rows[0][0]) && !is_numeric($rows[0][0])) {
            $start = 1;
        }

        for ($i = $start; $i < count($rows); $i++) {
            $row = $rows[$i];
            // Várjuk: [filmid, moziid, datum, nezoszam, bevetel] vagy kevesebb – csak a minimumot kérjük számból
            if (count($row) < 3) continue;

            $filmid   = isset($row[0]) ? (int)$row[0] : null;
            $moziid   = isset($row[1]) ? (int)$row[1] : null;
            $datum    = $row[2] ?? null;
            $nezoszam = isset($row[3]) && is_numeric($row[3]) ? (int)$row[3] : 0;
            $bevetel  = isset($row[4]) && is_numeric($row[4]) ? (int)$row[4] : 0;

            if (!$filmid || !$moziid || !$datum) continue;

            Eloadas::create([
                'filmid'   => $filmid,
                'moziid'   => $moziid,
                'datum'    => $datum,
                'nezoszam' => $nezoszam,
                'bevetel'  => $bevetel,
            ]);
        }
    }
}
