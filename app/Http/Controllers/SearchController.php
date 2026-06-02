<?php
namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Database;

class SearchController extends Controller
{
    public function suggest(): string
    {
        $q = trim(Request::input('q', ''));
        $type = Request::input('type', 'programs');

        if (strlen($q) < 2) {
            return $this->json(['results' => []]);
        }

        $db = Database::getInstance();
        $like = '%' . $q . '%';
        $results = [];

        if ($type === 'programs') {
            $rows = $db->fetchAll("
                SELECT p.id, p.title, u.name AS university, p.field
                FROM programs p
                JOIN universities u ON u.id = p.university_id
                WHERE p.title LIKE ? OR u.name LIKE ? OR p.field LIKE ?
                LIMIT 8
            ", [$like, $like, $like]);
            foreach ($rows as $r) {
                $results[] = [
                    'id' => $r['id'],
                    'title' => $r['title'],
                    'subtitle' => $r['university'] . ' · ' . $r['field'],
                    'url' => '/programs/' . $r['id'],
                ];
            }
        } elseif ($type === 'scholarships') {
            $rows = $db->fetchAll("
                SELECT id, name, provider, country
                FROM scholarships
                WHERE name LIKE ? OR provider LIKE ? OR country LIKE ?
                LIMIT 8
            ", [$like, $like, $like]);
            foreach ($rows as $r) {
                $results[] = [
                    'id' => $r['id'],
                    'title' => $r['name'],
                    'subtitle' => $r['provider'] . ' · ' . $r['country'],
                    'url' => '/scholarships/' . $r['id'],
                ];
            }
        }

        return $this->json(['results' => $results]);
    }
}