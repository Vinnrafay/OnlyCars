<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventEvents extends Model
{
    protected $fillable = [
        "nama_event",
        "tanggal_event",
        "lokasi_event",
        "jam_event",
        "deskripsi_event",
        "gambar_event"
    ];
}
