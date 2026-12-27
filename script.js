$(document).ready(function(){
  $("#regForm").submit(function(e){
    // JS fallback so the form works on static hosting (Netlify / GitHub Pages) where PHP does not run.
    // On PHP hosting, remove this preventDefault part and the form will submit to process.php.
    e.preventDefault();
    var name=$("#name").val(), email=$("#email").val(), phone=$("#phone").val();
    if(name==""||email==""||phone==""){ alert("Please fill Name, Email and Phone"); return; }
    var html="<h3 style='color:green'>Registration Successful!</h3><table>";
    html+="<tr><td><b>Name</b></td><td>"+name+"</td></tr>";
    html+="<tr><td><b>Email</b></td><td>"+email+"</td></tr>";
    html+="<tr><td><b>Phone</b></td><td>"+phone+"</td></tr>";
    html+="<tr><td><b>USN</b></td><td>"+$("#usn").val()+"</td></tr>";
    html+="<tr><td><b>Course</b></td><td>"+$("#course").val()+"</td></tr>";
    html+="<tr><td><b>Semester</b></td><td>"+$("#semester").val()+"</td></tr>";
    html+="<tr><td><b>Gender</b></td><td>"+$("#gender").val()+"</td></tr>";
    html+="<tr><td><b>Address</b></td><td>"+$("#address").val()+"</td></tr></table>";
    $("#result").html(html).show();
  });
});
