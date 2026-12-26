<%@ page language="java" contentType="text/html; charset=ISO-8859-1"
    pageEncoding="ISO-8859-1"%>
<%@ include file="DBConnection.jsp" %>

<!DOCTYPE html>
<html>
<head>
<meta charset="ISO-8859-1">
<title>User Registration</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: linear-gradient(to right, #0d3b66, #1d3557);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .card {
        border-radius: 12px;
        width: 400px;
    }

    .form-control {
        border-radius: 8px;
    }

    .btn-primary {
        border-radius: 8px;
    }
</style>

</head>

<body>

<div class="card shadow p-4">

    <h3 class="text-center mb-3"> Register</h3>

    <form method="post">

        <div class="mb-2">
            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
        </div>

        <div class="mb-2">
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>

        <div class="mb-2">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <div class="mb-2">
            <input type="number" name="age" class="form-control" placeholder="Age" required>
        </div>

        <div class="mb-2">
            <input type="text" name="income" class="form-control" placeholder="Income Group (BPL / Middle)" required>
        </div>

        <div class="mb-3">
            <input type="text" name="state" class="form-control" placeholder="State" required>
        </div>

        <button type="submit" name="register" class="btn btn-primary w-100">
            Register
        </button>

    </form>

    <div class="text-center mt-3">
        <a href="login.jsp">Already have an account? Login</a>
    </div>

</div>

<%
if(request.getParameter("register") != null){

    String name = request.getParameter("name");
    String email = request.getParameter("email");
    String password = request.getParameter("password");
    int age = Integer.parseInt(request.getParameter("age"));
    String income = request.getParameter("income");
    String state = request.getParameter("state");

    PreparedStatement ps = con.prepareStatement(
        "INSERT INTO users(name,email,password,age,income,state) VALUES(?,?,?,?,?,?)"
    );

    ps.setString(1, name);
    ps.setString(2, email);
    ps.setString(3, password);
    ps.setInt(4, age);
    ps.setString(5, income);
    ps.setString(6, state);

    ps.executeUpdate();
%>

<div class="alert alert-success text-center mt-3">
     Registered Successfully!
</div>

<%
}
%>

</body>
</html>