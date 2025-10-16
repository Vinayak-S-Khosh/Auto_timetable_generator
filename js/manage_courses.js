document.addEventListener("DOMContentLoaded", function () {
    // Toggle collapse/expand for each course
    const courseHeaders = document.querySelectorAll(".course-header");
    courseHeaders.forEach(header => {
        header.addEventListener("click", () => {
            const semesterContainer = header.nextElementSibling;
            const arrow = header.querySelector(".toggle-arrow");
            semesterContainer.style.display = semesterContainer.style.display === "block" ? "none" : "block";
            arrow.textContent = semesterContainer.style.display === "block" ? "▼" : "▶";
        });
    });

    // Confirm delete subject
    document.querySelectorAll(".delete-subject-btn").forEach(btn => {
        btn.addEventListener("click", function (e) {
            e.stopPropagation();
            const subjectId = this.dataset.id;
            if (confirm("Are you sure you want to delete this subject?")) {
                // TODO: AJAX delete
                console.log("Delete subject ID:", subjectId);
            }
        });
    });

    // Confirm delete course
    document.querySelectorAll(".delete-course-btn").forEach(btn => {
        btn.addEventListener("click", function (e) {
            e.stopPropagation();
            const dept = this.dataset.dept;
            if (confirm(`Are you sure you want to delete all subjects under course "${dept}"?`)) {
                // TODO: AJAX delete
                console.log("Delete course:", dept);
            }
        });
    });

    // Edit course button
    document.querySelectorAll(".edit-course-btn").forEach(btn => {
        btn.addEventListener("click", function (e) {
            e.stopPropagation();
            const dept = this.dataset.dept;
            // TODO: Show modal with current course name for editing
            console.log("Edit course:", dept);
        });
    });

    // Edit subject button
    document.querySelectorAll(".edit-subject-btn").forEach(btn => {
        btn.addEventListener("click", function (e) {
            e.stopPropagation();
            const subjectId = this.dataset.id;
            // TODO: Show modal with subject name/semester/board
            console.log("Edit subject ID:", subjectId);
        });
    });

    // Add subject button
    document.querySelectorAll(".add-subject-btn").forEach(btn => {
        btn.addEventListener("click", function (e) {
            e.stopPropagation();
            const dept = this.dataset.dept;
            const sem = this.dataset.sem;
            const board = this.dataset.board;
            // TODO: Show add subject modal
            console.log("Add subject to:", dept, sem, board);
        });
    });

    // Add course button
    document.getElementById("addCourseBtn").addEventListener("click", function () {
        // TODO: Show add course modal
        console.log("Add Course Clicked");
    });
});
// Modal open/close helpers
function openModal(id) {
    document.getElementById(id).style.display = "block";
}
function closeModal(id) {
    document.getElementById(id).style.display = "none";
}

// Hook for Add Course
document.getElementById("addCourseBtn").addEventListener("click", function () {
    openModal('addCourseModal');
});

// Hook for Add Subject (fill hidden fields + show modal)
document.querySelectorAll(".add-subject-btn").forEach(btn => {
    btn.addEventListener("click", function (e) {
        e.stopPropagation();
        const dept = this.dataset.dept;
        const sem = this.dataset.sem;
        const board = this.dataset.board;

        document.querySelector("#addSubjectForm [name='department']").value = dept;
        document.querySelector("#addSubjectForm [name='semester']").value = sem;
        document.querySelector("#addSubjectForm [name='board']").value = board;

        document.getElementById("deptDisplay").textContent = dept;
        document.getElementById("semDisplay").textContent = sem;
        document.getElementById("boardDisplay").textContent = board;

        openModal('addSubjectModal');
    });
});
// AJAX: Add Course
document.getElementById("addCourseForm").addEventListener("submit", function (e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch("add_course.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(response => {
        if (response === "success") {
            alert("Course added successfully!");
            location.reload();
        } else if (response === "exists") {
            alert("Course already exists.");
        } else {
            alert("Something went wrong.");
        }
    });
});

// AJAX: Add Subject
document.getElementById("addSubjectForm").addEventListener("submit", function (e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch("add_subject.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(response => {
        if (response === "success") {
            alert("Subject added successfully!");
            location.reload();
        } else {
            alert("Failed to add subject.");
        }
    });
});
// Edit Course button
document.querySelectorAll(".edit-course-btn").forEach(btn => {
    btn.addEventListener("click", function (e) {
        e.stopPropagation();
        const dept = this.dataset.dept;

        document.querySelector("#editCourseForm [name='old_course_name']").value = dept;
        document.querySelector("#editCourseForm [name='new_course_name']").value = dept;

        openModal("editCourseModal");
    });
});

// Edit Subject button
document.querySelectorAll(".edit-subject-btn").forEach(btn => {
    btn.addEventListener("click", function (e) {
        e.stopPropagation();
        const subjectId = this.dataset.id;

        fetch("get_subject.php?id=" + subjectId)
            .then(res => res.json())
            .then(data => {
                document.querySelector("#editSubjectForm [name='subject_id']").value = data.id;
                document.querySelector("#editSubjectForm [name='subject_name']").value = data.name;
                openModal("editSubjectModal");
            });
    });
});

// AJAX: Edit Course
document.getElementById("editCourseForm").addEventListener("submit", function (e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch("edit_course.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(response => {
        if (response === "success") {
            alert("Course updated!");
            location.reload();
        } else {
            alert("Update failed.");
        }
    });
});

// AJAX: Edit Subject
document.getElementById("editSubjectForm").addEventListener("submit", function (e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch("edit_subject.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(response => {
        if (response === "success") {
            alert("Subject updated!");
            location.reload();
        } else {
            alert("Update failed.");
        }
    });
});
// Delete Subject
document.querySelectorAll(".delete-subject-btn").forEach(btn => {
    btn.addEventListener("click", function (e) {
        e.stopPropagation();
        const subjectId = this.dataset.id;
        if (confirm("Are you sure you want to delete this subject?")) {
            fetch("delete_subject.php", {
                method: "POST",
                body: new URLSearchParams({ id: subjectId })
            })
            .then(res => res.text())
            .then(response => {
                if (response === "success") {
                    alert("Subject deleted.");
                    location.reload();
                } else {
                    alert("Failed to delete.");
                }
            });
        }
    });
});

// Delete Course
document.querySelectorAll(".delete-course-btn").forEach(btn => {
    btn.addEventListener("click", function (e) {
        e.stopPropagation();
        const dept = this.dataset.dept;
        if (confirm(`Are you sure you want to delete ALL subjects under course "${dept}"?`)) {
            fetch("delete_course.php", {
                method: "POST",
                body: new URLSearchParams({ department: dept })
            })
            .then(res => res.text())
            .then(response => {
                if (response === "success") {
                    alert("Course deleted.");
                    location.reload();
                } else {
                    alert("Failed to delete course.");
                }
            });
        }
    });
});
// Hook for Add Semester button
document.querySelectorAll(".add-semester-btn").forEach(btn => {
    btn.addEventListener("click", function (e) {
        e.stopPropagation();
        const dept = this.dataset.dept;

        document.querySelector("#addSemesterForm [name='department']").value = dept;

        openModal("addSemesterModal");
    });
});
// AJAX: Add Semester
document.getElementById("addSemesterForm").addEventListener("submit", function (e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch("add_semester.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(response => {
        if (response === "success") {
            alert("Semester added!");
            location.reload();
        } else if (response === "exists") {
            alert("Semester already exists for this board.");
        } else {
            alert("Failed to add semester.");
        }
    });
});
