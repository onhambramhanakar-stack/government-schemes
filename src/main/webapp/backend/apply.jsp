<%@ include file="DBConnection.jsp" %>

<!DOCTYPE html>
<html>
<head>
    <title>Apply for Scheme</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #f4f6f9; }
        .card { border-radius: 12px; }
    </style>
</head>

<body>

<div class="container mt-5">

<%
int user_id = (int)session.getAttribute("user_id");
int scheme_id = Integer.parseInt(request.getParameter("scheme_id"));

// Fetch full scheme details
PreparedStatement ps1 = con.prepareStatement("SELECT * FROM schemes WHERE id=?");
ps1.setInt(1, scheme_id);
ResultSet rs = ps1.executeQuery();
rs.next();
%>

<!-- SCHEME DETAILS -->
<div class="card shadow p-4">

    <h2 class="mb-3"><%= rs.getString("name") %></h2>

    <p><b>Category:</b> <%= rs.getString("category") %></p>

    <p><b>Description:</b> <%= rs.getString("description") %></p>

    <p><b>Benefits:</b> <%= rs.getString("benefits") %></p>

    <p><b>Eligibility:</b> <%= rs.getString("eligibility") %></p>

    <p><b>Documents Required:</b> <%= rs.getString("documents") %></p>

    <p><b>Age Limit:</b> <%= rs.getInt("min_age") %> - <%= rs.getInt("max_age") %></p>

    <p><b>State:</b> <%= rs.getString("state") %></p>

    <!-- APPLY BUTTON -->
    <button class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#confirmModal">
        Apply Now
    </button>

</div>

<!-- HOW TO APPLY -->
<div class="card shadow p-4 mt-4">
    <h4>How to Apply</h4>
    <ol>
        <li>Register/Login to the portal</li>
        <li>Check eligibility criteria</li>
        <li>Click on Apply Now</li>
        <li>Confirm your application</li>
        <li>Track status from dashboard</li>
    </ol>
</div>

<!-- MODAL -->
<div class="modal fade" id="confirmModal">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Confirm Application</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        Are you sure you want to apply for this scheme?
      </div>

      <div class="modal-footer">
        <form method="post">
            <button type="submit" name="apply" class="btn btn-success">Yes, Apply</button>
        </form>
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>

    </div>
  </div>
</div>

<%
if(request.getParameter("apply") != null){

    // CHECK DUPLICATE
    PreparedStatement check = con.prepareStatement(
        "SELECT * FROM applications WHERE user_id=? AND scheme_id=?"
    );
    check.setInt(1, user_id);
    check.setInt(2, scheme_id);
    ResultSet rsCheck = check.executeQuery();

    if(rsCheck.next()){
%>

<div class="alert alert-warning mt-4">
    You have already applied for this scheme.
</div>

<%
    } else {

        PreparedStatement ps = con.prepareStatement(
            "INSERT INTO applications(user_id, scheme_id, status) VALUES(?,?,?)"
        );

        ps.setInt(1, user_id);
        ps.setInt(2, scheme_id);
        ps.setString(3, "Submitted");

        ps.executeUpdate();
%>

<div class="alert alert-success mt-4">
     Application submitted successfully!
    <br><br>
    <a href="dashboard.jsp" class="btn btn-success btn-sm">Go to Dashboard</a>
</div>

<%
    }
}
%>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>