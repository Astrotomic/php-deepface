<?php

namespace Astrotomic\DeepFace\Enums;

enum Detector: string
{
    case OPENCV = 'opencv';
    case SSD = 'ssd';
    case DLIB = 'dlib';
    case MTCNN = 'mtcnn';
    case RETINAFACE = 'retinaface';
    case MEDIAPIPE = 'mediapipe';
    case YOLOV8 = 'yolov8';
    case YUNET = 'yunet';
    case SKIP = 'skip';
    case FASTMTCNN = 'fastmtcnn';
    case CENTERFACE = 'centerface';
    case YOLOV8N = 'yolov8n';
    case YOLOV8M = 'yolov8m';
    case YOLOV8L = 'yolov8l';
    case YOLOV11N = 'yolov11n';
    case YOLOV11S = 'yolov11s';
    case YOLOV11M = 'yolov11m';
    case YOLOV11L = 'yolov11l';
    case YOLOV12N = 'yolov12n';
    case YOLOV12S = 'yolov12s';
    case YOLOV12M = 'yolov12m';
    case YOLOV12L = 'yolov12l';
}
