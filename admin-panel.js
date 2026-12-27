const sideMenu = document.querySelector('aside');
const menuBtn = document.querySelector('#menu_bar');
const closeBtn = document.querySelector('#close_bar');
const themeToggler = document.querySelector('.theme-toggler')

menuBtn.addEventListener('click',()=>{
    sideMenu.style.display="block";
})
closeBtn.addEventListener('click',()=>{
    sideMenu.style.display="none";
})

// dark theme
themeToggler.addEventListener('click',()=>{
    document.body.classList.toggle("dark-theme-variables")
    themeToggler.querySelector('.fa-sun').classList.toggle('active')
    themeToggler.querySelector('.fa-moon').classList.toggle('active')
})

// sections

document.getElementById("showDashboard").onclick = function(){
    hideAll();
    document.getElementById("dashboardSection").style.display= "block";
}

document.getElementById("showProducts").onclick = function(){
    hideAll();
    document.getElementById("productsSection").style.display= "block";
}

document.getElementById("showTests").onclick = function(){
    hideAll();
    document.getElementById("testingSection").style.display= "block";
}

document.getElementById("showAddProducts").onclick = function(){
    hideAll();
    document.getElementById("addProductsSection").style.display= "block";
}


// document.getElementById("showAddtest").onclick = function(){
//     hideAll();
//     document.getElementById("addtestSection").style.display= "block";
// }

document.getElementById("showAdv-Srch").onclick = function(){
    hideAll();
    document.getElementById("Advanced-SearchSection").style.display= "block";
}

function hideAll(){
    document.getElementById("dashboardSection").style.display ="none";
    document.getElementById("productsSection").style.display ="none";
    document.getElementById("addProductsSection").style.display ="none";   
    document.getElementById("testingSection").style.display ="none";
    document.getElementById("addtestSection").style.display ="none";
    document.getElementById("Advanced-SearchSection").style.display ="none"; 

}

// viewall button
function ViewAll(){
    hideAll();
    document.getElementById("productsSection").style.display ="block";
    document.getElementById("productsSection").classList.add("active");   
}



