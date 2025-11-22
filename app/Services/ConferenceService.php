<?php

namespace App\Services;

use Illuminate\Support\Carbon;

class ConferenceService
{
    public function __construct()
    {
        $this->seed();
    }

    private function seed(): void
    {
        if (!session()->has('conferences')) {
            session([
                'conferences' => [
                    [
                        'id' => 1,
                        'title' => 'Laravel Basics',
                        'description' => 'Įvadas į Laravel karkasą.',
                        'speakers' => 'A. Developeris',
                        'date' => Carbon::now()->addDays(7)->toDateString(), // YYYY-MM-DD
                        'time' => '10:00', // HH:MM
                        'address' => 'Gedimino pr. 1, Vilnius',
                        'registered_user_ids' => [1],
                    ],
                    [
                        'id' => 2,
                        'title' => 'PHP Advanced',
                        'description' => 'Pažengęs PHP programavimas.',
                        'speakers' => 'B. Programuotojas',
                        'date' => Carbon::now()->subDays(2)->toDateString(),
                        'time' => '14:00',
                        'address' => 'Kaunas, Laisvės al. 10',
                        'registered_user_ids' => [],
                    ],
                ]
            ]);
        }
    }

    private function list(): array
    {
        return session('conferences', []);
    }

    private function saveAll(array $items): void
    {
        session(['conferences' => $items]);
    }

    public function all(): array
    {
        $items = $this->list();
        usort($items, function ($a, $b) {
            $ad = $a['date'] . ' ' . $a['time'];
            $bd = $b['date'] . ' ' . $b['time'];
            return strcmp($ad, $bd);
        });
        return $items;
    }

    public function find(int $id): ?array
    {
        foreach ($this->list() as $c) {
            if ($c['id'] === $id) {
                return $c;
            }
        }
        return null;
    }

    public function create(array $data): array
    {
        $items = $this->list();
        $nextId = empty($items) ? 1 : (max(array_column($items, 'id')) + 1);

        $new = [
            'id' => $nextId,
            'title' => $data['title'],
            'description' => $data['description'],
            'speakers' => $data['speakers'],
            'date' => $data['date'],
            'time' => $data['time'],
            'address' => $data['address'],
            'registered_user_ids' => [],
        ];
        $items[] = $new;
        $this->saveAll($items);
        return $new;
    }

    public function update(int $id, array $data): ?array
    {
        $items = $this->list();
        foreach ($items as &$c) {
            if ($c['id'] === $id) {
                $c['title'] = $data['title'];
                $c['description'] = $data['description'];
                $c['speakers'] = $data['speakers'];
                $c['date'] = $data['date'];
                $c['time'] = $data['time'];
                $c['address'] = $data['address'];
                $this->saveAll($items);
                return $c;
            }
        }
        return null;
    }

    public function delete(int $id): bool
    {
        $items = $this->list();
        foreach ($items as $idx => $c) {
            if ($c['id'] === $id) {
                if ($this->isPast($c)) {
                    return false; // cannot delete past
                }
                array_splice($items, $idx, 1);
                $this->saveAll($items);
                return true;
            }
        }
        return false;
    }

    public function register(int $id, int $userId): ?array
    {
        $items = $this->list();
        foreach ($items as &$c) {
            if ($c['id'] === $id) {
                if (!in_array($userId, $c['registered_user_ids'])) {
                    $c['registered_user_ids'][] = $userId;
                    $this->saveAll($items);
                }
                return $c;
            }
        }
        return null;
    }

    public function isPast(array $conf): bool
    {
        $dt = Carbon::parse($conf['date'] . ' ' . $conf['time']);
        return $dt->isPast();
    }
}
