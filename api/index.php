<?php

// Pastikan direktori cache sementara di Vercel (/tmp/views) tersedia
if (!is_dir('/tmp/views')) {
    @mkdir('/tmp/views', 0755, true);
}

// Entry point Laravel untuk Vercel Serverless
require __DIR__ . '/../public/index.php';
