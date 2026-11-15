<?php

namespace App\Services;

use Smalot\PdfParser\Parser;
use Throwable;
use ZipArchive;

class ResumeTextExtractor
{
    /**
     * Extrai o texto de um currículo PDF ou DOCX.
     *
     * Devolve uma string vazia quando o ficheiro não existe ou não é
     * possível ler o seu conteúdo, permitindo que a candidatura continue.
     */
    public function extract(string $absolutePath, ?string $extension = null): string
    {
        if (! is_file($absolutePath)) {
            return '';
        }

        $extension = strtolower($extension ?: pathinfo($absolutePath, PATHINFO_EXTENSION));

        try {
            return match ($extension) {
                'pdf' => $this->extractFromPdf($absolutePath),
                'docx' => $this->extractFromDocx($absolutePath),
                default => '',
            };
        } catch (Throwable) {
            return '';
        }
    }

    private function extractFromPdf(string $path): string
    {
        return (new Parser)->parseFile($path)->getText();
    }

    private function extractFromDocx(string $path): string
    {
        $archive = new ZipArchive;

        if ($archive->open($path) !== true) {
            return '';
        }

        $xml = $archive->getFromName('word/document.xml');
        $archive->close();

        if ($xml === false) {
            return '';
        }

        // Preserva as quebras de linha dos parágrafos e separa as palavras
        // ligadas por tabulações ou quebras manuais antes de remover as tags.
        $xml = preg_replace('/<\/w:p>/i', "</w:p>\n", $xml) ?? $xml;
        $xml = preg_replace('/<w:(br|tab)\b[^>]*\/?>/i', ' ', $xml) ?? $xml;

        return trim(html_entity_decode(strip_tags($xml), ENT_QUOTES | ENT_XML1, 'UTF-8'));
    }
}
