<?php
namespace App\Models;
use Illuminate\Support\Arr;

class Job {
    public static function all(): array
    {
        return [
        ['id' => 1, 'title' => 'professor', 'salary' => '$40000'],
        ['id' => 2, 'title' => 'programmer', 'salary' => '$1000000'],
        ['id' => 3, 'title' => 'prostituto', 'salary' => '$500000'],
        ];
    }
    public static function find( int $id)
    {
        return Arr::first(Job::all(),fn($job) => $job['id'] == $id);
    }
}
