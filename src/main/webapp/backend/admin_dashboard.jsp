<%@ page language="java" contentType="text/html; charset=ISO-8859-1"
    pageEncoding="ISO-8859-1"%>
<%@ include file="DBConnection.jsp" %>

<%
/* ================== CHART DATA ================== */

// Bar chart (Applications per scheme)
String schemeNames = "";
String schemeCounts = "";

Statement chartSt = con.createStatement();
ResultSet chartRs = chartSt.executeQuery(
    "SELECT s.name, COUNT(a.id) as total FROM applications a JOIN schemes s ON a.scheme_id=s.id GROUP BY s.name"
);

while(chartRs.next()){
    schemeNames += "'" + chartRs.getString("name") + "',";
    schemeCounts += chartRs.getInt("total") + ",";
}

// Pie chart (status distribution)
int approved = 0, rejected = 0, pending = 0;

ResultSet statusRs = chartSt.executeQuery("SELECT status, COUNT(*) as total FROM applications GROUP BY status");

while(statusRs.next()){
    String status = statusRs.getString("status");
    int count = statusRs.getInt("total");

    if(status.equals("Approved")) approved = count;
    else if(status.equals("Rejected")) rejected = count;
    else pending = count;
}
%>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { background-color: #f4f6f9; }

        .sidebar {
            height: 100vh;
            background: #1d3557;
            color: white;
            padding: 20px;
        }

        .sidebar a {
            color: white;
            display: block;
            margin: 12px 0;
            text-decoration: none;
        }

        .card {
            border-radius: 12px;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar">
            <h4> Admin Panel</h4>
            <a href="admin_dashboard.jsp">Dashboard</a>
            <a href="../frontend/index.html">Home</a>
        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-10 p-4">

            <h3 class="mb-4">Admin Overview</h3>

            <!-- STATS -->
            <div class="row mb-4">
                <%
                Statement st = con.createStatement();

                ResultSet r1 = st.executeQuery("SELECT COUNT(*) FROM applications");
                r1.next();
                int total = r1.getInt(1);

                ResultSet r2 = st.executeQuery("SELECT COUNT(*) FROM applications WHERE status='Approved'");
                r2.next();
                approved = r2.getInt(1);

                ResultSet r3 = st.executeQuery("SELECT COUNT(*) FROM applications WHERE status='Rejected'");
                r3.next();
                rejected = r3.getInt(1);

                ResultSet r4 = st.executeQuery("SELECT COUNT(*) FROM applications WHERE status='Submitted'");
                r4.next();
                pending = r4.getInt(1);
                %>

                <div class="col-md-3">
                    <div class="card p-3 text-center shadow">
                        <h6>Total Applications</h6>
                        <h3><%= total %></h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card p-3 text-center shadow">
                        <h6>Approved</h6>
                        <h3><%= approved %></h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card p-3 text-center shadow">
                        <h6>Rejected</h6>
                        <h3><%= rejected %></h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card p-3 text-center shadow">
                        <h6>Pending</h6>
                        <h3><%= pending %></h3>
                    </div>
                </div>
            </div>

            <!-- CHARTS -->
           

            <!-- TABLE -->
            <div class="card p-3 shadow">
                <h5>All Applications</h5>

                <table class="table table-bordered mt-3">
                    <tr>
                        <th>User ID</th>
                        <th>Scheme</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>

                    <%
                    ResultSet rs = st.executeQuery(
                        "SELECT a.id, a.user_id, s.name, a.status FROM applications a JOIN schemes s ON a.scheme_id=s.id"
                    );

                    while(rs.next()){
                        String status = rs.getString("status");
                    %>
                    <tr>
                        <td><%= rs.getInt("user_id") %></td>
                        <td><%= rs.getString("name") %></td>
                        <td>
                            <span class="badge bg-<%= status.equals("Approved") ? "success" : status.equals("Rejected") ? "danger" : "warning" %>">
                                <%= status %>
                            </span>
                        </td>
                        <td>
                            <a class="btn btn-success btn-sm" href="update_status.jsp?id=<%= rs.getInt("id") %>&status=Approved">Approve</a>
                            <a class="btn btn-danger btn-sm" href="update_status.jsp?id=<%= rs.getInt("id") %>&status=Rejected">Reject</a>
                        </td>
                    </tr>
                    <% } %>
                </table>
            </div>
            <br>
            <!--  CHARTS -->
            
             <div class="row mb-4">

                <div class="col-md-6">
                    <div class="card p-3 shadow">
                        <h5>Applications per Scheme</h5>
                        <canvas id="barChart"></canvas>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card p-3 shadow">
                        <h5>Status Distribution</h5>
                        <canvas id="pieChart"></canvas>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

<!-- CHART JS -->
<script>

// BAR CHART
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: [<%= schemeNames %>],
        datasets: [{
            label: 'Applications',
            data: [<%= schemeCounts %>]
        }]
    }
});

// PIE CHART
new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
        labels: ['Approved', 'Rejected', 'Pending'],
        datasets: [{
            data: [<%= approved %>, <%= rejected %>, <%= pending %>]
        }]
    }
});

</script>

</body>
</html>