<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// 1. Render skms.tanya for NRP 161124025
$myQuestions = \App\Models\QuestionSubmission::with(['faq', 'user', 'followups.user', 'followups.faq'])
    ->where('nrp', '161124025')
    ->latest()
    ->get();

$tanyaHtml = view('skms.tanya', [
    'studentNrp'      => '161124025',
    'prefillQuestion' => '',
    'studentEmail'    => 's161124025@student.ubaya.ac.id',
    'myQuestions'     => $myQuestions,
])->withErrors(new \Illuminate\Support\ViewErrorBag())->render();

$checks = [
    'tanya_kronologi_heading' => strpos($tanyaHtml, 'Kronologi Lanjutan') !== false,
    'tanya_followup_msg'      => strpos($tanyaHtml, 'udah tpi gaada') !== false,
    'tanya_followup_status'   => strpos($tanyaHtml, 'Menunggu Tanggapan Lanjutan') !== false,
];

// 2. Render questions.show for Ticket #25
$ticket25 = \App\Models\QuestionSubmission::with(['faq.categories', 'user', 'followups.user', 'followups.faq'])->find(25);
$publishedFaqs = \App\Models\Faq::with('categories')->where('status', 'terbit')->get();

$staffHtml = view('questions.show', [
    'ticket'            => $ticket25,
    'similarCandidates' => collect(),
    'publishedFaqs'     => $publishedFaqs,
])->withErrors(new \Illuminate\Support\ViewErrorBag())->render();

$checks['staff_kronologi_heading'] = strpos($staffHtml, 'Kronologi Lanjutan') !== false;
$checks['staff_followup_msg'] = strpos($staffHtml, 'udah tpi gaada') !== false;
$posHasil = strpos($staffHtml, 'HASIL PENANGANAN TIKET');
$posKron = strpos($staffHtml, 'Kronologi Lanjutan');
$posTindak = strpos($staffHtml, 'Tindak Lanjut Tiket');
$checks['staff_order_correct'] = ($posHasil !== false && $posKron !== false && $posTindak !== false && $posHasil < $posKron && $posKron < $posTindak);

foreach ($checks as $name => $ok) {
    echo ($ok ? '[PASS] ' : '[FAIL] ') . $name . "\n";
}
