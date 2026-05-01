const tDate = document.getElementById("tDate");
const tTime = document.getElementById("tTime");
const tName = document.getElementById("tName");
const tPhone = document.getElementById("tPhone");

// Traer datos del localStorage
tDate.textContent = localStorage.getItem("date") || "-";
tTime.textContent = localStorage.getItem("schedule") || "-";
tName.textContent = localStorage.getItem("name") || "-";
tPhone.textContent = localStorage.getItem("phone") || "-";
