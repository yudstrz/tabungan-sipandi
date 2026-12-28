<?php

namespace App\Database\Turso;

use Illuminate\Database\SQLiteConnection;

class TursoConnection extends SQLiteConnection
{
    // Inherits Laravel 11's full SQLite grammar, schema builder, and processor,
    // backed by TursoPdo over the Turso Hrana HTTP API.
}
