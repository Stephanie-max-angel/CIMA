 //JavaScript code for header movement
let lastScroll = 0;
const header = document.getElementById("header");
window.addEventListener("scroll", () => {
    let currentScroll = window.pageYOffset;

    if(currentScroll > lastScroll){
        header.style.top = "-80px";
    }
    else {
            header.style.top = "0";
    }
    lastScroll = currentScroll;
})
// RADIO BOX UNCLICK
const radios = document.querySelectorAll('input[name="Student_Gender"]');
let selected = null;

radios.forEach(radio => {
  radio.addEventListener("click", function() {
    if (this === selected) {
      this.checked = false;
      selected = null;
    } else {
      selected = this;
    }
  });
});
//FORM VALIDATION
function validation() {
  // Define all fields and their rules
  const fields = [
    { id: "Select_Grade", type: "select", errorId: "Grade1", name: "Grade level" },
    { id: "Student_Full_Name", type: "text", errorId: "Fullname1", name: "Student full name" },
    { id: "Student_Middle_Name", type: "text", errorId: "Middlename1", name: "Student middle name" },
    { id: "Student_Street_Address", type: "text", errorId: "Street1", name: "Street address" },
    { id: "Student_City", type: "text", errorId: "City1", name: "City" },
    { id: "Student_Zip_Code", type: "number", errorId: "Zipcode1", name: "Zip code" },
    { id: "Student_Email", type: "email", errorId: "Email1", name: "Email" },
    { id: "Student_Phone_Number", type: "phone", errorId: "Phonenumber1", name: "Phone number" },
    { id: "Father_Fullname", type: "text", errorId: "Fullname2", name: "Father full name" },

    { id: "Father_Phonenumber", type: "phone", errorId: "Phonenumber2", name: "Father phone number" },
    { id: "Father_Email", type: "email", errorId: "Email2", name: "Father email" },
    { id: "Mother_Fullname", type: "text", errorId: "Fullname3", name: "Mother full name" },
    { id: "Mother_Phonenumber", type: "phone", errorId: "Phonenumber3", name: "Mother phone number" },
    { id: "Mother_Email", type: "email", errorId: "Email3", name: "Mother email" },
  ];

  for (let field of fields) {
    const input = document.getElementById(field.id);
    const error = document.getElementById(field.errorId);
    const value = input.value.trim();

    // Reset error text
    error.innerHTML = "";

    // === VALIDATION RULES ===
    if (value === "") {
      error.innerHTML = `Please fill in ${field.name}**`;
      return false;
    }

    if (field.type === "text" && (value.length < 3 || !isNaN(value))) {
      error.innerHTML = `Invalid ${field.name}**`;
      return false;
    }

    if (field.type === "number" && isNaN(value)) {
      error.innerHTML = `${field.name} must be numeric**`;
      return false;
    }

    if (field.type === "phone" && (!/^\d{11}$/.test(value))) {
      error.innerHTML = `${field.name} must be 11 digits**`;
      return false;
    }

    if (field.type === "email" && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
      error.innerHTML = `Please enter a valid ${field.name}**`;
      return false;
    }
  }

  return true; // Passes validation
}





