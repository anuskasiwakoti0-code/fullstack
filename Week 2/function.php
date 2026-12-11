
<?php

// Format the course duration
function formatDuration($weeks) {
    if ($weeks == 1) {
        return "1 week";
    }

    return $weeks . " weeks";
}

// Get courses according to their level
function getCoursesByLevel($courses, $level) {
    return array_filter($courses, function($course) use ($level) {
        return $course["category"]["Level"] == $level;
    });
}

// Create a summary of all courses
function getCourseSummaries($courses) {
    return array_map(function($course) {
        return $course["title"] . " (" .
            formatDuration($course["category"]["Length"]) . ")";
    }, $courses);
}

// Calculate the total study duration
function getTotalWeeks($courses) {
    return array_reduce($courses, function($total, $course) {
        return $total + $course["category"]["Length"];
    }, 0);
}

?>
