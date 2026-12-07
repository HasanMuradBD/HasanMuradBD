<?php
namespace Database\Seeders;

use App\Models\SpeakingPrompt;
use App\Models\Test;
use Illuminate\Database\Seeder;

/**
 * Practice Speaking Test 1 — Part 1 (interview), Part 2 (cue card), Part 3 (discussion).
 */
class PracticeSpeakingTestSeeder extends Seeder
{
    public function run(): void
    {
        $test = Test::firstOrCreate(
            ['title' => 'Practice Speaking Test 1 — Hometown & Technology'],
            [
                'type'                => 'module_practice',
                'module'              => 'speaking',
                'academic_or_general' => 'both',
                'duration_minutes'    => 14,
                'total_questions'     => 3,
                'is_active'           => true,
            ]
        );

        if ($test->speakingPrompts()->exists()) return;

        SpeakingPrompt::create([
            'test_id'               => $test->id,
            'part_number'           => 'part_1',
            'topic'                 => 'Your hometown',
            'prompt_text'           => 'The examiner will ask you some general questions about yourself and your hometown. Answer naturally in full sentences.',
            'follow_up_questions'   => [
                'Where is your hometown and what is it like?',
                'What do you like most about living there?',
                'Has your hometown changed much in recent years?',
                'Would you recommend your hometown to a tourist? Why?',
            ],
            'cue_card_notes'        => null,
            'time_allowed_seconds'  => 300,
            'band_7_model_transcript' => null,
        ]);

        SpeakingPrompt::create([
            'test_id'               => $test->id,
            'part_number'           => 'part_2',
            'topic'                 => 'Describe a piece of technology you find useful',
            'prompt_text'           => 'You will have 1 minute to prepare, then speak for 1 to 2 minutes. You can make notes during preparation.',
            'follow_up_questions'   => null,
            'cue_card_notes'        => "Describe a piece of technology that you find useful in your daily life.\n\nYou should say:\n  • what it is\n  • how long you have used it\n  • how you use it\n\nand explain why you find it so useful.",
            'time_allowed_seconds'  => 120,
            'band_7_model_transcript' => null,
        ]);

        SpeakingPrompt::create([
            'test_id'               => $test->id,
            'part_number'           => 'part_3',
            'topic'                 => 'Technology and society',
            'prompt_text'           => 'The examiner will ask you to discuss more abstract ideas connected to the Part 2 topic. Give developed, reasoned answers.',
            'follow_up_questions'   => [
                'How has technology changed the way people communicate?',
                'Do you think people rely too much on technology nowadays?',
                'What are the disadvantages of technology in the workplace?',
                'How might technology change education in the future?',
            ],
            'cue_card_notes'        => null,
            'time_allowed_seconds'  => 300,
            'band_7_model_transcript' => null,
        ]);
    }
}
