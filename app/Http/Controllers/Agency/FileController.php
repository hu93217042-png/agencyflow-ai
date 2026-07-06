<?php
namespace App\Http\Controllers\Agency;
use App\Http\Controllers\Controller;
use App\Models\{File,Folder};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
class FileController extends Controller {
    public function index(Request $request) {
        $agency=auth()->user()->agency;
        $folderId=$request->folder_id;
        $folders=Folder::where('agency_id',$agency->id)->where('parent_id',$folderId)->get();
        $files=File::where('agency_id',$agency->id)->where('folder_id',$folderId)
            ->with('uploader:id,name')
            ->when($request->search,fn($q,$s)=>$q->where('original_name','like',"%$s%"))
            ->latest()->paginate(30)->withQueryString();
        $breadcrumb=[];
        if ($folderId) {
            $folder=Folder::find($folderId);
            $breadcrumb[]=['id'=>$folder->id,'name'=>$folder->name];
        }
        return Inertia::render('Agency/Files/Index',compact('folders','files','folderId','breadcrumb'));
    }
    public function upload(Request $request) {
        $request->validate(['file'=>'required|file|max:102400','folder_id'=>'nullable|exists:folders,id']);
        $agency=auth()->user()->agency;
        $f=$request->file('file');
        $path=$f->store("agency/{$agency->id}",'public');
        $ext=$f->getClientOriginalExtension();
        $category=match(true) {
            in_array($ext,['jpg','jpeg','png','gif','webp','svg'])=>'image',
            in_array($ext,['pdf','doc','docx','xls','xlsx','ppt','pptx','txt'])=>'document',
            in_array($ext,['mp4','avi','mov','mkv'])=>'video',
            in_array($ext,['mp3','wav','ogg'])=>'audio',
            in_array($ext,['zip','rar','7z','tar'])=>'archive',
            default=>'other'
        };
        File::create(['agency_id'=>$agency->id,'folder_id'=>$request->folder_id,'original_name'=>$f->getClientOriginalName(),'path'=>$path,'disk'=>'public','mime_type'=>$f->getMimeType(),'size'=>$f->getSize(),'category'=>$category,'uploaded_by'=>auth()->id(),'is_client_visible'=>$request->boolean('is_client_visible',true)]);
        return back()->with('success','تم رفع الملف');
    }
    public function download(File $file) {
        abort_unless($file->agency_id===auth()->user()->agency_id,403);
        return Storage::disk($file->disk)->download($file->path,$file->original_name);
    }
    public function destroy(File $file) {
        abort_unless($file->agency_id===auth()->user()->agency_id,403);
        Storage::disk($file->disk)->delete($file->path);
        $file->delete();
        return back()->with('success','تم الحذف');
    }
    public function createFolder(Request $request) {
        $request->validate(['name'=>'required|string|max:255']);
        Folder::create(['agency_id'=>auth()->user()->agency_id,'parent_id'=>$request->parent_id,'name'=>$request->name,'created_by'=>auth()->id()]);
        return back()->with('success','تم إنشاء المجلد');
    }
}
