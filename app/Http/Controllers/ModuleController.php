<?php

namespace App\Http\Controllers;

use App\Models\Module;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
  
    public function store(Request $request)
    {
        $module = new Module();
        $module->name = $request->input('name');
        
        $module->save();
        
        return redirect()->route('modules.showall')->with('success', 'Module created successfully.');
    }

    public function show()
    {
        return view('modulecreate');
    }

    
    public function showallmodules()
    {
        
        $listofModules = Module::withCount('quizzes')->paginate(10);
        
        return view('module', compact('listofModules'));
    }


    public function edit($id)
    {
        $module = Module::findOrFail($id);
        return view('modulecreate', compact('module'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:modules,name,'.$id 
        ]);

        $module = Module::findOrFail($id);
        $module->name = $request->input('name');
        
        $module->save();

        return redirect()->route('modules.showall')->with('success', 'Module updated successfully.');
    }

    public function destroy($id)
    {
        $module = Module::findOrFail($id);
        $module->delete();
        
        return redirect()->route('modules.showall')->with('success', 'Module deleted successfully.');
    }
}