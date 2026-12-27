// sections
// tester-admin-panel

document.getElementById("tester-showDashboard").onclick = function(){
    testerHideAll();
    document.getElementById("tester-dashboardSection").style.display= "block";
}

document.getElementById("tester-showProducts").onclick = function(){
    testerHideAll();
    document.getElementById("tester-productsSection").style.display= "block";
}
 
document.getElementById("tester-showTests").onclick = function(){
    testerHideAll();
    document.getElementById("tester-testingSection").style.display= "block";
}

document.getElementById("tester-showAddtest").onclick = function(){
    testerHideAll();
    document.getElementById("tester-addtestSection").style.display= "block";
}

function testerHideAll(){
    document.getElementById("tester-dashboardSection").style.display ="none";
    document.getElementById("tester-productsSection").style.display ="none";
    document.getElementById("tester-testingSection").style.display ="none";
    document.getElementById("tester-addtestSection").style.display= "none";

}

// viewall button
function ViewAll(){
    testerHideAll();
    document.getElementById("tester-productsSection").style.display ="block";
    document.getElementById("tester-productsSection").classList.add("active");   
}