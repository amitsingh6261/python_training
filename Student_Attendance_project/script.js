
function validateStudentForm() {
    let roll = document.getElementById("roll_no").value.trim();
    let name = document.getElementById("name").value.trim();
    let studentClass = document.getElementById("class").value.trim();

    if (roll === "" || name === "" || studentClass === "") {
        alert("Please fill all the fields!");
        return false;
    }

    if (!/^[a-zA-Z ]+$/.test(name)) {
        alert("Please enter a valid student name!");
        return false;
    }

    alert("Student details are valid!");
    return true;
}

function validateAttendanceForm() {
    let student = document.getElementById("student_id").value;
    let date = document.getElementById("attendance_date").value;
    let status = document.getElementById("status").value;

    if (student === "" || date === "" || status === "") {
        alert("Please fill all attendance details!");
        return false;
    }

    return true;
}

function searchStudent() {

    let input = document.getElementById("search").value.toLowerCase();

    let table = document.getElementById("studentTable");

    let rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) {

        let data = rows[i].innerText.toLowerCase();

        if (data.includes(input)) {
            rows[i].style.display = "";
        } else {
            rows[i].style.display = "none";
        }

    }
}

document.getElementById("search")?.addEventListener("keyup", searchStudent);

