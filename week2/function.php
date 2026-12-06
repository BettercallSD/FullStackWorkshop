<?php
        function formatDuration($weeks) {
            return $weeks . " Weeks";
        }

        function getCoursesByLevel($courses, $level) {
            return array_filter($courses, function($course) use ($level) {
                return $course["category"]["Level"] === $level;
            });
        }

        function getCourseSummaries($courses) {
            return array_map(function($course) {
                return $course["name"] . " (" . formatDuration($course["category"]["Length"]) . ")";
            }, $courses);
        }

        function getTotalWeeks($courses) {
            return array_reduce($courses, function($total, $course) {
                return $total + $course["category"]["Length"];
            }, 0);
        }
?>