<?php

return [
    // Jam pengambilan yang bisa dipilih customer
    'slots' => ['09:00 - 11:00', '11:00 - 13:00', '13:00 - 15:00', '15:00 - 17:00', '17:00 - 19:00'],

    // Maksimal pesanan aktif (pending/paid) per tanggal + slot
    'slot_capacity' => (int) env('BOOKING_SLOT_CAPACITY', 5),

    // Pemesanan boleh dibuat sampai berapa hari ke depan
    'max_days_ahead' => (int) env('BOOKING_MAX_DAYS_AHEAD', 30),
];
