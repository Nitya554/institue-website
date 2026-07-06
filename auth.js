function checkLogin(page)
{
    const user = localStorage.getItem("userEmail");

    if(!user)
    {
        alert("Please Login First");
        window.location.href = "login.html";
    }
    else
    {
        window.location.href = page;
    }
}