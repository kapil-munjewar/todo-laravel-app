<?php

namespace App\Http\Controllers;

use App\Models\Task;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use phpDocumentor\Reflection\Types\Null_;

class TaskManager extends Controller
{
    public function addTask(){
        return view('tasks.add');
    }

    public function taskList(){
        $tasks = Task::where('user_id', Auth::id())->where("status", Null)->paginate(3);
        return view('welcome', ['tasks' => $tasks]);
    }

    public function addTaskPost(Request $request){
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'deadline' => 'required'
        ]);

        $task = new Task();

        $task->title = $request->title;
        $task->description = $request->description;
        $task->deadline = $request->deadline;
        $task->user_id = Auth::id();
        
        if($task->save()){
            return redirect()->route('home')
            ->with('success','Task added successfully!');
        }else{
            return redirect()->route('task.add')
            ->with('error','Task not added!');
        }
    }

    public function taskStatusUpdated($id){
        if(Task::where('user_id', Auth::id())->where('id', $id)->update(['status' => 'completed'])){
            return redirect(route('home'))->with('success', 'Task completed!');
        }
        return redirect(route('home'))->with('error', 'Task does not completed!');
    }

    public function taskDelete($id){
        if(Task::where('user_id', Auth::id())->where('id', $id)->delete()){
            return redirect(route('home'))->with('success', 'Task deleted!');
        }
        return redirect(route('home'))->with('error', 'Task does not deleted!');
    }
}
