<?php

namespace Modules\User\Traits;

use Setting;

trait BuildWatchSettings
{
    private $clientWatchSetting;
    private $course;
    private $lesson;

    public function buildClientWatchSettings($clientWatchSetting, $course = null, $lesson = null)
    {
        $liveClientWatchSetting = null;
        $this->course = $course;
        $this->lesson = $lesson;


        if(!$clientWatchSetting){

            if($liveClientWatchSetting == null && optional($this->lesson)->watchSetting){
                $liveClientWatchSetting = optional($this->lesson)->watchSetting;
            }
    
            if($liveClientWatchSetting == null && optional($this->course)->watchSetting){
    
                $liveClientWatchSetting = optional($this->course)->watchSetting;
            }
        }

        $this->clientWatchSetting = $liveClientWatchSetting ?? $clientWatchSetting;

        return (object)[
            'watch_status' => $this->getWatchStatus(),
            'max_watchs_counts' => $this->getMaxWatchsCounts(),
            'watch_percentage' => $this->getWatchPercentage(),
            'earbuds_only' => $this->getEarbudsOnly(),
        ];
    }

    public function buildLessonWatchSetting($clientWatchSetting, $course = null, $lesson = null)
    {
        $liveClientWatchSetting = null;
        $this->course = $course;
        $this->lesson = $lesson;


        if(!$clientWatchSetting){

            if($liveClientWatchSetting == null && optional($this->lesson)->watchSetting){
                $liveClientWatchSetting = optional($this->lesson)->watchSetting;
            }
    
            if($liveClientWatchSetting == null && optional($this->course)->watchSetting){
    
                $liveClientWatchSetting = optional($this->course)->watchSetting;
            }
        }

        $this->clientWatchSetting = $liveClientWatchSetting ?? $clientWatchSetting;

        return (object)[
            'watch_percentage' => $this->getWatchPercentage(),
            'earbuds_only' => $this->getEarbudsOnly(),
        ];
    }

    public function getWatchStatus()
    {
        if($this->clientWatchSetting){
            return $this->clientWatchSetting->watch_status;
        }else{
            if(Setting::get('watchs.watch_status')){
                return Setting::get('watchs.watch_status') == 'on' ? 1 : 0;
            }else{
                return 0;
            }
        }
    }

    public function getMaxWatchsCounts()
    {
       return (int)($this->clientWatchSetting ? $this->clientWatchSetting->max_watchs_counts : Setting::get('watchs.max_watchs_counts') ?? 0);
    }

    public function getWatchPercentage()
    {
        return (float)($this->clientWatchSetting ? $this->clientWatchSetting->watch_percentage : Setting::get('watchs.watch_percentage') ?? 0);
    }

    public function getEarbudsOnly()
    {
        if($this->clientWatchSetting){
            return $this->clientWatchSetting->earbuds_only;
        }else{
            if(Setting::get('watchs.earbuds_only')){
                return Setting::get('watchs.earbuds_only') == 'on' ? 1 : 0;
            }else{
                return 0;
            }
        }
    }
}