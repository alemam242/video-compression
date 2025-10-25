<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use FFMpeg;
use FFMpeg\Coordinate\Dimension;
use FFMpeg\Format\Video\X264;

class VideoController extends Controller
{
    public function test(){
        FFMpeg::open('video.webm')
        ->export()
        ->inFormat(new \FFMpeg\Format\Video\X264)
        ->resize(640, 480)
        ->save('ocean.mp4');

        return 'Video converted successfully';
    }

    public function test2()
    {
        FFMpeg::open('video.webm')
            ->export()
            ->inFormat(
                (new X264('aac'))
                    // ->setKiloBitrate(1000) // compress to around 1 Mbps, good quality
                    ->setKiloBitrate(1200) // compress to around 800 Kbps, good quality
            )
            ->addFilter('-vf', 'scale=1280:-2') // keep aspect ratio automatically
            // ->addFilter('-preset', 'medium')    // balance between speed & quality
            ->addFilter('-preset', 'slow') // better compression, but slower
            ->save('compressed1200.mp4');

        return 'Video compressed successfully';
    }
}
