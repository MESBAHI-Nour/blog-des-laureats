<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\DB;

class DatabaseConnectionTest extends TestCase
{
    public function test_database_connection(): void
    {
        $result = DB::selectOne('SELECT DATABASE() AS db');

        $this->assertSame('blog_laureats_s1_test', $result->db);
    }
}