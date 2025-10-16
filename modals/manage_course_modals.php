<!-- ADD COURSE MODAL -->
<div id="addCourseModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('addCourseModal')">&times;</span>
    <h2>Add Course</h2>
    <form id="addCourseForm">
      <label>Course Name:</label>
      <input type="text" name="course_name" required>
      <button type="submit">Add Course</button>
    </form>
  </div>
</div>

<!-- ADD SEMESTER MODAL -->
<div id="addSemesterModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('addSemesterModal')">&times;</span>
    <h2>Add Semester</h2>
    <form id="addSemesterForm">
      <input type="hidden" name="department">
      <label>Semester:</label>
      <select name="semester" required>
        <option value="">-- Select Semester --</option>
        <option value="1st Sem">1st Sem</option>
        <option value="2nd Sem">2nd Sem</option>
        <option value="3rd Sem">3rd Sem</option>
        <option value="4th Sem">4th Sem</option>
        <option value="5th Sem">5th Sem</option>
        <option value="6th Sem">6th Sem</option>
      </select>

      <label>Board:</label>
      <select name="board" required>
        <option value="">-- Select Board --</option>
        <option value="MGU">MGU</option>
        <option value="AICTE">AICTE</option>
      </select>

      <button type="submit">Add Semester</button>
    </form>
  </div>
</div>

<!-- ADD SUBJECT MODAL -->
<div id="addSubjectModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('addSubjectModal')">&times;</span>
    <h2>Add Subject</h2>
    <form id="addSubjectForm">
      <input type="hidden" name="department">
      <input type="hidden" name="semester">
      <input type="hidden" name="board">

      <p><b>Department:</b> <span id="deptDisplay"></span></p>
      <p><b>Semester:</b> <span id="semDisplay"></span></p>
      <p><b>Board:</b> <span id="boardDisplay"></span></p>

      <label>Subject Name:</label>
      <input type="text" name="subject_name" required>
      <button type="submit">Add Subject</button>
    </form>
  </div>
</div>

<!-- EDIT COURSE MODAL -->
<div id="editCourseModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('editCourseModal')">&times;</span>
    <h2>Edit Course</h2>
    <form id="editCourseForm">
      <input type="hidden" name="old_course_name">
      <label>New Course Name:</label>
      <input type="text" name="new_course_name" required>
      <button type="submit">Save Changes</button>
    </form>
  </div>
</div>

<!-- EDIT SUBJECT MODAL -->
<div id="editSubjectModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('editSubjectModal')">&times;</span>
    <h2>Edit Subject</h2>
    <form id="editSubjectForm">
      <input type="hidden" name="subject_id">
      <label>Subject Name:</label>
      <input type="text" name="subject_name" required>
      <button type="submit">Save Changes</button>
    </form>
  </div>
</div>
