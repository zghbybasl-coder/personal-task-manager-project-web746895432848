function loadDashboard() {
    fetch("../backend/reports/dashboard_stats.php")
        .then(function(response) {
            return response.json();
        })
        .then(function(data) {
            if (data.success == false) {
                document.getElementById("message").innerHTML = data.message;
                return;
            }

            document.getElementById("total").innerHTML = data.stats.total;
            document.getElementById("completed").innerHTML = data.stats.completed;
            document.getElementById("inProgress").innerHTML = data.stats.in_progress;
            document.getElementById("pending").innerHTML = data.stats.pending;
            document.getElementById("upcoming").innerHTML = data.stats.upcoming;
            document.getElementById("overdue").innerHTML = data.stats.overdue;

            var upcomingHTML = "";
            data.upcoming_tasks.forEach(function(task) {
                upcomingHTML += "<li>" + task.title + " - " + task.due_date + "</li>";
            });
            if (upcomingHTML == "") upcomingHTML = "<li>No upcoming tasks</li>";
            document.getElementById("upcomingList").innerHTML = upcomingHTML;

            var overdueHTML = "";
            data.overdue_tasks.forEach(function(task) {
                overdueHTML += "<li>" + task.title + " - " + task.due_date + "</li>";
            });
            if (overdueHTML == "") overdueHTML = "<li>No overdue tasks</li>";
            document.getElementById("overdueList").innerHTML = overdueHTML;
        })
        .catch(function() {
            document.getElementById("message").innerHTML =
                "Could not load dashboard data. Check the server and database.";
        });
}

loadDashboard();
