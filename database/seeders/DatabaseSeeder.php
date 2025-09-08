<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Task;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $personal = Project::create(['name'=>'Personal']);
        $work = Project::create(['name'=>'Work']);

        Task::create(['name'=>'Buy groceries', 'priority'=>1, 'project_id'=>$personal->id]);
        Task::create(['name'=>'Finish report', 'priority'=>1, 'project_id'=>$work->id]);
        Task::create(['name'=>'Call John', 'priority'=>2, 'project_id'=>$personal->id]);
    }
}
