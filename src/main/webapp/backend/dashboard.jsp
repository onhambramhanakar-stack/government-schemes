<%@ page language="java" contentType="text/html; charset=ISO-8859-1"
    pageEncoding="ISO-8859-1"%>
    <%@ include file="DBConnection.jsp" %>
<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #f4f6f9; }
        .sidebar {
            height: 100vh;
            background: #0d3b66;
            color: white;
            padding: 20px;
        }
        .sidebar a {
            color: white;
            display: block;
            margin: 10px 0;
            text-decoration: none;
        }
        .card { border-radius: 10px; }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar">
            <h4> User Panel</h4>
            <a href="dashboard.jsp">Dashboard</a>
            <a href="schemes.jsp">Browse Schemes</a>
            <a href="logout.jsp">Logout</a>
        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-10 p-4">

            <h3 class="mb-4">Dashboard Overview</h3>

            <!-- CARDS -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card p-3 shadow text-center">
                        <h5>Total Applications</h5>
                        <h3>
                        <%
                        int user_id = (int)session.getAttribute("user_id");
                        Statement st1 = con.createStatement();
                        ResultSet rs1 = st1.executeQuery("SELECT COUNT(*) FROM applications WHERE user_id="+user_id);
                        rs1.next();
                        out.print(rs1.getInt(1));
                        %>
                        </h3>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card p-3 shadow text-center">
                        <h5>Approved</h5>
                        <h3>
                        <%
                        ResultSet rs2 = st1.executeQuery("SELECT COUNT(*) FROM applications WHERE user_id="+user_id+" AND status='Approved'");
                        rs2.next();
                        out.print(rs2.getInt(1));
                        %>
                        </h3>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card p-3 shadow text-center">
                        <h5>Pending</h5>
                        <h3>
                        <%
                        ResultSet rs3 = st1.executeQuery("SELECT COUNT(*) FROM applications WHERE user_id="+user_id+" AND status='Submitted'");
                        rs3.next();
                        out.print(rs3.getInt(1));
                        %>
                        </h3>
                    </div>
                </div>
            </div>

            <!-- APPLICATION TABLE -->
            <div class="card p-3 shadow">
                <h5>Your Applications</h5>

                <table class="table table-striped mt-3">
                    <tr>
                        <th>Scheme</th>
                        <th>Status</th>
                    </tr>

                    <%
                    PreparedStatement ps = con.prepareStatement(
                        "SELECT s.name, a.status FROM applications a JOIN schemes s ON a.scheme_id=s.id WHERE a.user_id=?"
                    );
                    ps.setInt(1, user_id);
                    ResultSet rs = ps.executeQuery();

                    while(rs.next()){
                    %>
                    <tr>
                        <td><%= rs.getString("name") %></td>
                        <td>
                            <span class="badge bg-<%= rs.getString("status").equals("Approved") ? "success" : rs.getString("status").equals("Rejected") ? "danger" : "warning" %>">
                                <%= rs.getString("status") %>
                            </span>
                        </td>
                    </tr>
                    <% } %>
                </table>
            </div>

        </div>
    </div>
</div>

</body>
</html>
