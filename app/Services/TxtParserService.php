<?php

namespace App\Services;

class TxtParserService
{
    /**
     * Parse a TXT file in the InfoHub format and return a flat array
     * of credential fields ready to fill into the form.
     */
    public function parse(string $content): array
    {
        $data = [];

        // ── Client Details ────────────────────────────────────────────
        $data['name']    = $this->line($content, 'Name');
        $data['address'] = $this->line($content, 'Address');
        $data['mobile']  = $this->line($content, 'Mobile');

        // ── Domain & Hosting (first Email/Password block) ─────────────
        $hostingBlock = $this->section($content, 'Domain & Hosting', 'DB Credentials');
        if ($hostingBlock) {
            $data['hosting_email']    = $this->line($hostingBlock, 'Email');
            $data['hosting_password'] = $this->line($hostingBlock, 'Password');
        }

        // ── DB Credentials ────────────────────────────────────────────
        $dbBlock = $this->section($content, 'DB Credentials', 'Website');
        if ($dbBlock) {
            $data['db_name']     = $this->colonValue($dbBlock, 'db');
            $data['db_username'] = $this->colonValue($dbBlock, 'username');
            $data['db_password'] = $this->colonValue($dbBlock, 'password');
        }

        // ── Website ───────────────────────────────────────────────────
        $webBlock = $this->section($content, 'Website', null);
        if ($webBlock) {
            $data['website_url']      = $this->colonValue($webBlock, 'URL');
            $data['login_url']        = $this->colonValue($webBlock, 'Login URL');
            $data['website_email']    = $this->colonValue($webBlock, 'E-mail');
            $data['website_password'] = $this->colonValue($webBlock, 'Password');
        }

        // Remove empty strings
        return array_filter($data, fn($v) => $v !== null && $v !== '');
    }

    // Extract "Key: value" pattern (with space after colon)
    private function line(string $text, string $key): ?string
    {
        if (preg_match('/^' . preg_quote($key, '/') . ':\s*(.+)$/m', $text, $m)) {
            return trim($m[1]);
        }
        return null;
    }

    // Extract "key:value" pattern (no space after colon, used in DB/Website section)
    private function colonValue(string $text, string $key): ?string
    {
        if (preg_match('/^' . preg_quote($key, '/') . ':(.*)$/m', $text, $m)) {
            return trim($m[1]);
        }
        return null;
    }

    // Extract text between two section headings
    private function section(string $text, string $start, ?string $end): ?string
    {
        $startPattern = preg_quote($start, '/');
        if ($end) {
            $endPattern = preg_quote($end, '/');
            if (preg_match('/' . $startPattern . '.*?---\s*(.*?)(?=' . $endPattern . ')/s', $text, $m)) {
                return $m[1];
            }
        } else {
            if (preg_match('/' . $startPattern . '.*?---\s*(.*?)$/s', $text, $m)) {
                return $m[1];
            }
        }
        return null;
    }
}
