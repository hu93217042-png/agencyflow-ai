<?php
use Illuminate\Support\Facades\Broadcast;
Broadcast::channel('App.Models.User.{id}', fn($user,$id)=>(int)$user->id===(int)$id);
Broadcast::channel('agency.{agencyId}', fn($user,$agencyId)=>(int)$user->agency_id===(int)$agencyId);
Broadcast::channel('project.{projectId}', fn($user,$projectId)=>$user->projects()->where('project_id',$projectId)->exists());
