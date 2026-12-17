<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== QUESTION FOLLOWUPS ===\n";
$followups = \App\Models\QuestionFollowup::all();
echo "Total followups: " . $followups->count() . "\n";
foreach ($followups as $f) {
    echo "Followup #{$f->id} | ticket_id={$f->question_submission_id} | sender={$f->sender_type} | msg={$f->message}\n";
}

echo "\n=== RECENT TICKETS ===\n";
$tickets = \App\Models\QuestionSubmission::withCount('followups')->latest('id')->take(10)->get();
foreach ($tickets as $t) {
    echo "Ticket #{$t->id} | nrp={$t->nrp} | status={$t->status} | is_followup=" . ($t->is_followup ? '1' : '0') . " | followups_count={$t->followups_count} | q={$t->pertanyaan}\n";
}

echo "\n=== TICKET #1 ===\n";
$t1 = \App\Models\QuestionSubmission::with('followups')->find(1);
if ($t1) {
    echo "Ticket #1 | nrp={$t1->nrp} | status={$t1->status} | followups=" . $t1->followups->count() . " | q={$t1->pertanyaan}\n";
} else {
    echo "Ticket #1 not found\n";
}
