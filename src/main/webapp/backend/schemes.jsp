<%@ page language="java" contentType="text/html; charset=ISO-8859-1"
    pageEncoding="ISO-8859-1"%>
    <%@ include file="DBConnection.jsp" %>


<!DOCTYPE html>
<html>
<head>
<meta charset="ISO-8859-1">
<title>Schemes</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background-color: #f4f6f9;
    }

    .navbar {
        background-color: #0d3b66;
    }

    .card {
        border-radius: 12px;
        transition: 0.3s;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    .scheme-title {
        font-weight: bold;
        font-size: 18px;
    }
</style>

</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="../index.html">Gov Schemes</a>

        <div class="ms-auto">
            <a href="dashboard.jsp" class="btn btn-light btn-sm">Dashboard</a>
            <a href="logout.jsp" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<!-- PAGE TITLE -->
<div class="container mt-4">
    <h3 class="mb-4">Available Schemes</h3>

    <div class="row">

    <%
    Statement st = con.createStatement();
    ResultSet rs = st.executeQuery("SELECT * FROM schemes");

    while(rs.next()){
    %>

        <!-- CARD -->
        <div class="col-md-4 mb-4">
            <div class="card shadow p-3">

                <div class="scheme-title">
                    <%= rs.getString("name") %>
                </div>

                <p class="text-muted">
                    Category: <%= rs.getString("category") %>
                </p>

                <p>
                    Age: <%= rs.getInt("min_age") %> - <%= rs.getInt("max_age") %>
                </p>

                <p>
                    State: <%= rs.getString("state") %>
                </p>
                <p><b>Description:</b> <%= rs.getString("description") %></p>

				<p><b>Benefits:</b> <%= rs.getString("benefits") %></p>

				<p><b>Eligibility:</b> <%= rs.getString("eligibility") %></p>

				<p><b>Documents Required:</b> <%= rs.getString("documents") %></p>

                <a href="apply.jsp?scheme_id=<%= rs.getInt("id") %>" 
                   class="btn btn-primary w-100">
                    Apply Now
                </a>

            </div>
        </div>

    <%
    }
    %>

    </div>
</div>

</body>
</html>