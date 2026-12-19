document.getElementById("registrationForm").addEventListener("submit", function (event) {
    const requiredFields = [
        { name: "student_name", label: "Student Name" },
        { name: "phone_number", label: "Phone Number" },
        { name: "university", label: "University" },
        { name: "email", label: "Email" },
        { name: "course_name", label: "Course Name" },
        { name: "kcse_grade", label: "KCSE Grade" },
        { name: "kcse_year", label: "KCSE Year" },
        { name: "intake", label: "Intake" }
    ];

    for (const field of requiredFields) {
        const input = this.elements[field.name];
        if (!input || input.value.trim() === "") {
            alert("Please enter or select your " + field.label + ".");
            if (input) input.focus();
            event.preventDefault();
            return;
        }
    }

    const emailValue = this.elements["email"].value.trim();
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(emailValue)) {
        alert("Please enter a valid email address (e.g., john@gmail.com).");
        this.elements["email"].focus();
        event.preventDefault();
        return;
    }

    const yearValue = this.elements["kcse_year"].value.trim();
    if (!/^\d{4}$/.test(yearValue)) {
        alert("Please enter a valid 4-digit KCSE Year (e.g., 2024).");
        this.elements["kcse_year"].focus();
        event.preventDefault();
        return;
    }
});