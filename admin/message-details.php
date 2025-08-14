<?php

    $sql = "SELECT con_name AS contact_name, con_email AS contact_email, con_msg AS con_message
            FROM contacts";

    $result = $conn->query($sql);
    $msgs = [];

    if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $msgs[] = $row;
    }
    }

    $fsql = "SELECT fbname AS feedback_name, feedback AS feedback_msg
            FROM feedbacks";

    $feedback_result = $conn->query($fsql);
    $fbs = [];

    if ($feedback_result->num_rows > 0) {
    while($fbrow = $feedback_result->fetch_assoc()) {
        $fbs[] = $fbrow;
    }
    }
?>