<?php
namespace Database\Seeders;

use App\Models\Test;
use App\Models\WritingPrompt;
use Illuminate\Database\Seeder;

/**
 * Practice Writing Test 1 (Academic) — Task 1 (chart description) + Task 2 (essay).
 */
class PracticeWritingTestSeeder extends Seeder
{
    public function run(): void
    {
        $test = Test::firstOrCreate(
            ['title' => 'Practice Writing Test 1 — Academic'],
            [
                'type'                => 'module_practice',
                'module'              => 'writing',
                'academic_or_general' => 'academic',
                'duration_minutes'    => 60,
                'total_questions'     => 2,
                'is_active'           => true,
            ]
        );

        if ($test->writingPrompts()->exists()) return;

        WritingPrompt::create([
            'test_id'              => $test->id,
            'task_number'          => 'task_1',
            'prompt_text'          => "You should spend about 20 minutes on this task.\n\nThe chart below shows the percentage of households in owned and rented accommodation in England and Wales between 1918 and 2011.\n\nSummarise the information by selecting and reporting the main features, and make comparisons where relevant.\n\nWrite at least 150 words.",
            'data_description'     => "Owned accommodation rose from 23% (1918) to a peak of 69% (2001), then dipped to 64% (2011). Rented accommodation fell from 77% (1918) to 31% (2001), then rose to 36% (2011). The crossover point — where owned overtook rented — occurred around 1971.",
            'band_7_model_answer'  => "The chart illustrates the proportion of households that owned versus rented their homes in England and Wales over a period of almost a century, from 1918 to 2011.\n\nOverall, home ownership increased dramatically across the period, while the share of rented accommodation fell by a similar margin, with the two trends crossing over in the early 1970s.\n\nIn 1918, the vast majority of households rented, at 77%, while only 23% owned their homes. Over the following decades the gap narrowed steadily, and by 1971 the two figures were roughly equal at around 50% each. Thereafter, ownership continued to climb, reaching a peak of 69% in 2001.\n\nIn the final decade shown, however, this trend reversed slightly: ownership fell to 64% by 2011, while renting recovered to 36%. Despite this late shift, owned accommodation remained far more common than rented accommodation at the end of the period than at the beginning.",
            'time_allowed_minutes' => 20,
            'word_target_min'      => 150,
        ]);

        WritingPrompt::create([
            'test_id'              => $test->id,
            'task_number'          => 'task_2',
            'prompt_text'          => "You should spend about 40 minutes on this task.\n\nSome people believe that unpaid community service should be a compulsory part of high school programmes (for example working for a charity, improving the neighbourhood or teaching sports to younger children).\n\nTo what extent do you agree or disagree?\n\nGive reasons for your answer and include any relevant examples from your own knowledge or experience.\n\nWrite at least 250 words.",
            'data_description'     => null,
            'band_7_model_answer'  => "It is sometimes argued that secondary schools should require students to undertake unpaid community service as a condition of graduation. While I acknowledge that compulsion raises questions of personal freedom, I broadly agree that mandatory community service would benefit both young people and society.\n\nThose who oppose compulsory service often argue that volunteering loses its meaning when forced. There is some truth to this: the spirit of charity is rooted in choice, and obliging teenagers to participate may breed resentment rather than genuine goodwill. Furthermore, students already face heavy academic workloads, and adding compulsory hours could increase stress and detract from study.\n\nNevertheless, the advantages are, in my view, more compelling. Firstly, community service develops practical skills and civic awareness that classrooms rarely provide. A student who spends a term helping at a care home, for instance, learns empathy, communication and responsibility far more vividly than from a textbook. Secondly, such schemes expose young people to social realities beyond their immediate circle, fostering a sense of shared responsibility that benefits the wider community.\n\nMoreover, the objection about 'forced' volunteering overlooks the fact that schools compel many beneficial activities, from mathematics to physical education, precisely because their long-term value is not always obvious to teenagers at the time.\n\nIn conclusion, although compulsory community service limits individual choice, the personal growth and social cohesion it promotes outweigh this drawback. I therefore believe schools should integrate it into the curriculum, ideally with enough flexibility for students to choose causes that genuinely interest them.",
            'time_allowed_minutes' => 40,
            'word_target_min'      => 250,
        ]);
    }
}
