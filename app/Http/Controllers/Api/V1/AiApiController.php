<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Services\AiService;
use Illuminate\Http\Request;
class AiApiController extends Controller {
    public function __construct(private AiService $ai) {}
    public function chat(Request $request) {
        $request->validate(['message'=>'required|string|max:2000']);
        $agency=auth()->user()->agency;
        if (!$this->ai->hasQuotaAvailable($agency)) return response()->json(['error'=>'quota_exceeded'],429);
        $result=$this->ai->chat($agency,'أنت مساعد ذكي لإدارة الأعمال.',$request->message,['feature'=>'chat']);
        return response()->json(['response'=>$result['content'],'tokens'=>$result['tokens'],'cost'=>$result['cost']]);
    }
    public function generateTasks(Request $request) {
        $request->validate(['description'=>'required|string|min:20']);
        $tasks=$this->ai->generateTasks(auth()->user()->agency,$request->description);
        return response()->json(['tasks'=>$tasks]);
    }
    public function generateContent(Request $request) {
        $request->validate(['type'=>'required|string','description'=>'required|string|min:10']);
        $content=$this->ai->generateContent(auth()->user()->agency,$request->type,$request->description);
        return response()->json(['content'=>$content]);
    }
}
