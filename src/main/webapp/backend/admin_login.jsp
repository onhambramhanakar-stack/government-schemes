<%@ page language="java" contentType="text/html; charset=ISO-8859-1"
    pageEncoding="ISO-8859-1"%>
<%@ include file="DBConnection.jsp" %>

<!DOCTYPE html>
<html>
<head>
<meta charset="ISO-8859-1">
<title>Admin Login</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: linear-gradient(to right, #1d3557, #0d3b66);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .card {
        border-radius: 12px;
        width: 380px;
    }

    .form-control {
        border-radius: 8px;
    }

    .btn-dark {
        border-radius: 8px;
    }
</style>

</head>

<body>

<div class="card shadow p-4">

    <h3 class="text-center mb-3">Admin Login</h3>

    <form method="post">

        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Admin Email" required>
        </div>

        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <button type="submit" name="login" class="btn btn-dark w-100">
            Login as Admin
        </button>

    </form>

    <div class="text-center mt-3">
        <a href="../frontend/index.html">Back to Home</a>
    </div>

</div>

<%
if(request.getParameter("login") != null){

    String email = request.getParameter("email");
    String password = request.getParameter("password");

    PreparedStatement ps = con.prepareStatement(
        "SELECT * FROM admin WHERE email=? AND password=?"
    );

    ps.setString(1, email);
    ps.setString(2, password);

    ResultSet rs = ps.executeQuery();

    if(rs.next()){
        session.setAttribute("admin", email);
        response.sendRedirect("admin_dashboard.jsp");
    } else {
%>

<div class="alert alert-danger text-center mt-3">
    Invalid Admin Credentials
</div>

<%
    }
}
%>

</body>
</html>