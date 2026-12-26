<%@ page language="java" contentType="text/html; charset=ISO-8859-1"
    pageEncoding="ISO-8859-1"%>
    <%@ include file="DBConnection.jsp" %>
<!DOCTYPE html>
<html>
<head>
<meta charset="ISO-8859-1">
<title>Insert title here</title>
</head>
<body>


<%
int id = Integer.parseInt(request.getParameter("id"));
String status = request.getParameter("status");

PreparedStatement ps = con.prepareStatement(
    "UPDATE applications SET status=? WHERE id=?"
);

ps.setString(1, status);
ps.setInt(2, id);

ps.executeUpdate();

response.sendRedirect("admin_dashboard.jsp");
%>
</body>
</html>