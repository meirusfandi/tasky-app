<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\Repositories\TaskRepositoryInterface;
use App\Infrastructure\Repositories\EloquentTaskRepository;
use App\UseCases\Task\CreateTask;
use App\UseCases\Task\UpdateTask;
use App\UseCases\Task\DeleteTask;
use App\UseCases\Task\ReorderTasks;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(TaskRepositoryInterface::class, EloquentTaskRepository::class);
        $this->app->bind(CreateTask::class, function($app){
            return new CreateTask($app->make(TaskRepositoryInterface::class));
        });
        $this->app->bind(UpdateTask::class, function($app){
            return new UpdateTask($app->make(TaskRepositoryInterface::class));
        });
        $this->app->bind(DeleteTask::class, function($app){
            return new DeleteTask($app->make(TaskRepositoryInterface::class));
        });
        $this->app->bind(ReorderTasks::class, function($app){
            return new ReorderTasks($app->make(TaskRepositoryInterface::class));
        });
    }

    public function boot(){}
}
