<?php
include_once("../controllers/AttendanceController.php");

$attendanceController = new AttendanceController();

$class_id = $_GET['class_id'] ;

$month = $_GET['month'];

$results = $attendanceController->getAttendanceByMonthly($class_id);
$new_month = date("m",strtotime($month));
$year = date("Y",strtotime($month));
$monthLastDay = cal_days_in_month(CAL_GREGORIAN,$new_month,$year);
    try{
        $fp = fopen("C:\\xampp\htdocs\Host Myanmar\PHP Project\student-attendance-26-10-24\\report.csv","w");

        // For Header
        $headers = ['Student Name'];

        for($i=1; $i <= $monthLastDay; $i++){
            $headers[] = $i;
        }
        $totals = ["Total Pesent","Total Late","Total Absent","Total Holiday"];
        for($i=1; $i <= count($totals); $i++){
            $headers[] = $totals[$i-1];
        }
        fputcsv($fp,$headers);

        // For reports
        $reports = [];
        foreach($results as $key=>$row){
            $reports[$key][0] = $row['studentName'];
            $tp= 0;
            $tl= 0;
            $ta= 0;
            $th= 0;
            for($i=1; $i<= $monthLastDay; $i++){
                $day= str_pad($i, 2, 0, STR_PAD_LEFT);
                switch(($row['attendance'][$month."-".$day] ?? '')){
                    case "present":
                        $reports[$key][$i]= "Present";
                        $tp += 1;
                        break;
                    case "late":
                        $reports[$key][$i]= "Late";
                        $tl += 1;
                        break;
                    case "absent":
                        $reports[$key][$i]= "Absent";
                        $ta += 1;
                        break;
                    case "holiday":
                        $reports[$key][$i]= "Holiday";
                        $th += 1;
                        break;
                    case "":
                        $reports[$key][$i]= "";
                        break;
                }
            }
            $reports[$key][$monthLastDay+1] = $tp;
            $reports[$key][$monthLastDay+2] = $tl;
            $reports[$key][$monthLastDay+3] = $ta;
            $reports[$key][$monthLastDay+4] = $th;
        }

        foreach($reports as $row){
            fputcsv($fp,$row);
        }


        header("Content-type:application/csv");
        header("Content-Disposition:attachment; filename=report.csv");

        foreach($headers as $header){
            echo $header . ",";
        }
        echo "\n";
        foreach($reports as $key=>$report){
            foreach($report as $index=> $res){
                echo $res .  ",";
            }
            echo "\n";
        }

    }
    catch(Exception $e){
        echo $e->getMessage();
    }

?>
