<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $category=Category::All();
        return view('admin.category.index',['categories'=>$category]);

    }
    public function create()
    {
         return view('admin.category.add');
    }
    public function store(Request $request)
    {
        // return $request->input();
        
        $category= new Category();
         if(!empty($request->image))
         {
            $image=$request->image;
            $ext=$image->getClientOriginalExtension();
            $imageName=time().'.'.$ext;
            $image->move(public_path('upload/category'),$imageName);

            $category->image=$imageName;
         }
        $category->name=$request->input('name');
        $category->slug=$request->input('slug');
        $category->description=$request->input('description');
        $category->status=$request->input('status')==true ? '1':'0';
        $category->popular=$request->input('popular')==true ? '1':'0';
        $category->meta_title=$request->input('meta_title');
        $category->meta_descrip=$request->input('meta_descrip');
        $category->meta_keywords=$request->input('meta_keywords');
        $category->save();
        return redirect('categories')->with('status','Category Saved Successfully');
        dd($category);

    }
    public function edit($id)
    {
         $category=Category::find($id);
         return view('admin.category.edit',['cate'=>$category]);
    }
    public function update(Request $request,$id)
    {
        $data=Category::find($request->id);
        if($request->hasFile('image'))
         {
          
            $path='assets/uploads/category/'.$data->image;
            if(File::exists($path))
            {
                File::delete($path);
            }
            $file=$request->file('image');
            $ex=$file->getClientOriginalName();
            $filename=time().'.'.$ex;
            $file->move('assets/uploads/category/',$filename);
            $data->image=$filename;
         }
         $data->name=$request->name;
         $data->slug=$request->slug;
         $data->description=$request->description;
         $data->status=$request->status==true ?'1':'0';
         $data->popular=$request->popular==true ?'1':'0';
         $data->meta_title=$request->meta_title;
         $data->meta_descrip=$request->meta_descrip;
         $data->meta_keywords=$request->meta_keywords;
         $data->save();
         return redirect('categories')->with('status','Category Upadate Successfully');
    }
    public function delete($id)
    {
         $data=Category::find($id);
         $data->delete();
         return redirect('categories')->with('status','Category Deleted Successfully');
    }
}
