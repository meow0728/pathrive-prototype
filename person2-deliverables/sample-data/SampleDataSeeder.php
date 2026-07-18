<?php

/**
 * DRAFT — Person 2 preparation. Not registered in DatabaseSeeder.
 * Person 1: adjust model/table/column names to the real migrations, then move to
 * database/seeders/. Assumes at least one EC user and one Project Leader user exist
 * (created by Person 1's auth seeding) — ids resolved below.
 *
 * Covers: 2 trainings, 10 participants, 3 attendance days, 1 evaluation form
 * with sample questions, 3 evaluation responses, 2 document rows (metadata only),
 * 3 impact assessments (Draft/Submitted/Reviewed), and sample notifications.
 */

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        $ec = DB::table('users')->where('role', 'extension_coordinator')->value('id');
        $pl = DB::table('users')->where('role', 'project_leader')->value('id') ?? $ec;

        // ── Trainings ──────────────────────────────────────────────
        $basketry = DB::table('trainings')->insertGetId([
            'title'               => 'Basic Basketry and Handicraft Making',
            'area'                => 'Brgy. San Roque, Sogod',
            'description'         => 'Hands-on training on rattan and bamboo handicraft production.',
            'date_start'          => now()->subDays(14)->toDateString(),
            'date_end'            => now()->addDays(7)->toDateString(),
            'status'              => 'Ongoing',
            'trainer_id'          => $pl,
            'target_participants' => 25,
            'created_by'          => $ec,
            'created_at'          => now(), 'updated_at' => now(),
        ]);

        $welding = DB::table('trainings')->insertGetId([
            'title'               => 'Shielded Metal Arc Welding (SMAW) NC II Preparation',
            'area'                => 'CIT Campus, SLSU',
            'description'         => 'Welding fundamentals for NC II assessment readiness.',
            'date_start'          => now()->subMonths(2)->toDateString(),
            'date_end'            => now()->subMonth()->toDateString(),
            'status'              => 'Completed',
            'trainer_id'          => $pl,
            'target_participants' => 20,
            'created_by'          => $ec,
            'created_at'          => now(), 'updated_at' => now(),
        ]);

        // ── Participants (from participants.csv) ───────────────────
        $csv = array_map('str_getcsv', file(__DIR__.'/participants.csv'));
        $header = array_shift($csv);

        $participantIds = [];
        foreach ($csv as $i => $row) {
            $p = array_combine($header, $row);
            $participantIds[] = DB::table('participants')->insertGetId([
                'full_name'        => $p['full_name'],
                'id_number'        => $p['id_number'],
                'phone'            => $p['phone'],
                'address'          => $p['address'],
                'age'              => (int) $p['age'],
                'sex'              => $p['sex'],
                'barangay'         => $p['barangay'],
                'municipality'     => $p['municipality'],
                'beneficiary_type' => $p['beneficiary_type'],
                'training_id'      => $i < 6 ? $basketry : $welding, // first 6 in basketry, rest in welding
                'is_active'        => true,
                'created_at'       => now(), 'updated_at' => now(),
            ]);
        }

        // ── Attendance: 3 session days for the basketry training ───
        $basketryPids = array_slice($participantIds, 0, 6);
        foreach ([12, 10, 7] as $dayIndex => $daysAgo) {
            foreach ($basketryPids as $pIndex => $pid) {
                // Mix of statuses: participant 2 late on day 1, participant 5 absent on day 2
                $status = 'Present';
                if ($dayIndex === 0 && $pIndex === 2) $status = 'Late';
                if ($dayIndex === 1 && $pIndex === 5) $status = 'Absent';

                DB::table('attendance')->insert([
                    'training_id'    => $basketry,
                    'participant_id' => $pid,
                    'session_date'   => now()->subDays($daysAgo)->toDateString(),
                    'status'         => $status,
                    'time_in'        => $status === 'Absent' ? null : ($status === 'Late' ? '08:45' : '08:00'),
                    'time_out'       => $status === 'Absent' ? null : '17:00',
                    'recorded_by'    => $pl,
                    'created_at'     => now(), 'updated_at' => now(),
                ]);
            }
        }

        // ── Evaluation form + responses (welding, completed) ───────
        $questions = [
            ['label' => 'Overall Rating', 'type' => 'rating', 'required' => true, 'options' => []],
            ['label' => 'Was the training relevant to your livelihood?', 'type' => 'yesno', 'required' => true, 'options' => []],
            ['label' => 'Which part was most useful?', 'type' => 'multiple_choice', 'required' => true,
             'options' => ['Hands-on activity', 'Lecture', 'Group work', 'Training materials']],
            ['label' => 'What did you learn from this training?', 'type' => 'text', 'required' => false, 'options' => []],
            ['label' => 'Suggestions for improvement', 'type' => 'text', 'required' => false, 'options' => []],
        ];

        $formId = DB::table('evaluation_forms')->insertGetId([
            'training_id' => $welding,
            'title'       => 'SMAW Training Evaluation Form',
            'questions'   => json_encode($questions),
            'created_by'  => $ec,
            'sent_at'     => now()->subDays(20),
            'created_at'  => now(), 'updated_at' => now(),
        ]);

        $sampleAnswers = [
            [5, 'Yes', 'Hands-on activity', 'Proper electrode handling and safety.', 'More practice hours please.'],
            [4, 'Yes', 'Lecture', 'Reading welding symbols.', ''],
            [3, 'No', 'Group work', '', 'Venue was too hot in the afternoon.'],
        ];

        // NOTE: beneficiary ids 1..3 assumed from Person 1's user seeding — adjust.
        foreach ($sampleAnswers as $i => $answers) {
            DB::table('evaluation_responses')->insert([
                'form_id'        => $formId,
                'training_id'    => $welding,
                'beneficiary_id' => $i + 1,
                'answers'        => json_encode($answers),
                'submitted_at'   => now()->subDays(18 - $i),
                'created_at'     => now(), 'updated_at' => now(),
            ]);
        }

        // ── Documents (metadata only — upload real files via the UI to test storage) ──
        DB::table('documents')->insert([
            [
                'training_id'   => $basketry,
                'uploaded_by'   => $ec,
                'file_name'     => 'doc_sample_manual.pdf',
                'original_name' => 'Basketry Training Manual.pdf',
                'file_type'     => 'pdf',
                'file_size'     => 245760,
                'file_path'     => 'documents/doc_sample_manual.pdf',
                'visibility'    => 'public',
                'created_at'    => now(), 'updated_at' => now(),
            ],
            [
                'training_id'   => null,
                'uploaded_by'   => $pl,
                'file_name'     => 'doc_sample_budget.docx',
                'original_name' => 'Extension Program Budget 2026.docx',
                'file_type'     => 'docx',
                'file_size'     => 51200,
                'file_path'     => 'documents/doc_sample_budget.docx',
                'visibility'    => 'restricted',
                'created_at'    => now(), 'updated_at' => now(),
            ],
        ]);

        // ── Impact assessments: one per status ─────────────────────
        $evaluator = DB::table('users')->where('role', 'evaluator')->value('id') ?? $ec;

        DB::table('impact_assessments')->insert([
            [
                'evaluator_id' => $evaluator,
                'training_id'  => $welding,
                'title'        => 'SMAW NC II Post-Training Impact Assessment',
                'description'  => 'Draft notes: 12 of 18 completers report using welding skills for income.',
                'status'       => 'Draft',
                'submitted_at' => null,
                'created_at'   => now(), 'updated_at' => now(),
            ],
            [
                'evaluator_id' => $evaluator,
                'training_id'  => $welding,
                'title'        => 'SMAW Employment Outcomes Report',
                'description'  => 'Survey of completers 30 days after training: 4 employed, 6 income-generating.',
                'status'       => 'Submitted',
                'submitted_at' => now()->subDays(5),
                'created_at'   => now(), 'updated_at' => now(),
            ],
            [
                'evaluator_id' => $evaluator,
                'training_id'  => $welding,
                'title'        => 'Initial Skills Retention Assessment',
                'description'  => 'On-site observation two weeks post-training.',
                'status'       => 'Reviewed',
                'submitted_at' => now()->subDays(15),
                'ec_notes'     => 'Well documented. Include cost-benefit notes next cycle.',
                'reviewed_at'  => now()->subDays(12),
                'created_at'   => now(), 'updated_at' => now(),
            ],
        ]);

        // ── Notifications: one per spec event type ─────────────────
        $notifications = [
            [$pl, $basketry, 'You have been assigned as Project Leader for: Basic Basketry and Handicraft Making'],
            [1,   $basketry, 'You have been enrolled in training: Basic Basketry and Handicraft Making'],
            [1,   $welding,  'An evaluation form is available for training: SMAW NC II Preparation'],
            [$ec, $welding,  'New impact assessment submitted: SMAW Employment Outcomes Report'],
            [$ec, $basketry, 'New document uploaded for training: Basic Basketry and Handicraft Making'],
            [$pl, $welding,  "Training 'SMAW NC II Preparation' is now Completed"],
        ];

        foreach ($notifications as $i => [$userId, $trainingId, $message]) {
            DB::table('notifications')->insert([
                'user_id'     => $userId,
                'training_id' => $trainingId,
                'message'     => $message,
                'is_read'     => $i < 2, // first two already read, rest unread (tests the badge)
                'created_at'  => now()->subDays(6 - $i),
                'updated_at'  => now()->subDays(6 - $i),
            ]);
        }
    }
}
