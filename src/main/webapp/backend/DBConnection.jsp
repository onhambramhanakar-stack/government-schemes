<%@ page language="java" contentType="text/html; charset=UTF-8"
    pageEncoding="UTF-8"%>
<%@ page import="java.sql.*" %>

<%
Connection con = null;
String dbHost = System.getenv("DB_HOST") != null ? System.getenv("DB_HOST") : "127.0.0.1";
String dbPort = System.getenv("DB_PORT") != null ? System.getenv("DB_PORT") : "3306";
String dbName = System.getenv("DB_NAME") != null ? System.getenv("DB_NAME") : "gov_schemes";
String dbUser = System.getenv("DB_USER") != null ? System.getenv("DB_USER") : "root";
String dbPassword = System.getenv("DB_PASSWORD") != null ? System.getenv("DB_PASSWORD") : "";
String jdbcUrl = "jdbc:mysql://" + dbHost + ":" + dbPort + "/" + dbName
    + "?useSSL=false&allowPublicKeyRetrieval=true&serverTimezone=Asia/Kolkata&characterEncoding=UTF-8";

try {
    Class.forName("com.mysql.cj.jdbc.Driver");
    con = DriverManager.getConnection(jdbcUrl, dbUser, dbPassword);
} catch (Exception e) {
    throw new RuntimeException(
        "Unable to connect to MySQL. Start XAMPP MySQL and verify the database settings.",
        e
    );
}
%>
