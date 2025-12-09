<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Attendance System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Student Attendance System</h1>
                <p class="text-gray-600 mt-1">Computer Science - Semester 5 | Date: <span id="current-date"></span></p>
            </div>
            
            <!-- Quick Stats -->
            <div class="flex flex-wrap gap-4">
                <div class="bg-white px-4 py-3 rounded-lg border shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-check text-green-600"></i>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">Present</div>
                            <div id="present-count" class="text-xl font-bold text-green-600">0</div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white px-4 py-3 rounded-lg border shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-times text-red-600"></i>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">Absent</div>
                            <div id="absent-count" class="text-xl font-bold text-red-600">0</div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white px-4 py-3 rounded-lg border shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-clock text-orange-600"></i>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">Late</div>
                            <div id="late-count" class="text-xl font-bold text-orange-600">0</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Control Panel -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 mb-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <h3 class="font-semibold text-gray-700">Mark Attendance:</h3>
                    <div class="flex gap-2">
                        <button id="mark-all-present" class="px-4 py-2 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 flex items-center gap-2">
                            <i class="fas fa-check"></i> Mark All Present
                        </button>
                        <button id="mark-all-absent" class="px-4 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 flex items-center gap-2">
                            <i class="fas fa-times"></i> Mark All Absent
                        </button>
                        <button id="clear-all" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 flex items-center gap-2">
                            <i class="fas fa-undo"></i> Clear All
                        </button>
                    </div>
                </div>
                
                <div class="flex items-center gap-3">
                    <span class="text-sm text-gray-600">Auto-save:</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="auto-save" class="sr-only peer" checked>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                    <button id="save-attendance" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 flex items-center gap-2">
                        <i class="fas fa-save"></i> Save Attendance
                    </button>
                </div>
            </div>
        </div>

        <!-- Attendance Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b flex justify-between items-center">
                <h2 class="text-xl font-semibold text-gray-800">Today's Attendance - <span id="attendance-date"></span></h2>
                <div class="flex gap-2">
                    <div class="relative">
                        <input type="text" placeholder="Search students..." class="pl-10 pr-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-200">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                    <button class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 flex items-center gap-2">
                        <i class="fas fa-file-excel"></i> Export
                    </button>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Roll No
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Student
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                USN
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider text-center">
                                Mark Present
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider text-center">
                                Mark Absent
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider text-center">
                                Mark Late
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Remarks
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="attendance-table">
                        <!-- Student rows will be added here -->
                    </tbody>
                </table>
            </div>
            
            <!-- Summary -->
            <div class="px-6 py-4 border-t bg-gray-50">
                <div class="flex flex-wrap justify-between items-center">
                    <div class="flex items-center gap-6">
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                            <span class="text-sm">Present</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                            <span class="text-sm">Absent</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 bg-orange-500 rounded-full"></div>
                            <span class="text-sm">Late</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                            <span class="text-sm">Not Marked</span>
                        </div>
                    </div>
                    <div class="text-sm text-gray-600">
                        <span id="total-students">0</span> students | 
                        <span id="marked-count">0</span> marked | 
                        <span id="pending-count">0</span> pending
                    </div>
                </div>
            </div>
        </div>

        <!-- Legend -->
        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                <h4 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                    <i class="fas fa-info-circle text-blue-500"></i> How to Use
                </h4>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-start gap-2">
                        <i class="fas fa-check text-green-500 mt-0.5"></i>
                        Click <span class="font-medium">✓ Present</span> to mark student present
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-times text-red-500 mt-0.5"></i>
                        Click <span class="font-medium">✗ Absent</span> to mark student absent
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-clock text-orange-500 mt-0.5"></i>
                        Click <span class="font-medium">⏰ Late</span> to mark student as late
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-edit text-blue-500 mt-0.5"></i>
                        Add remarks for special cases (medical leave, etc.)
                    </li>
                </ul>
            </div>
            
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                <h4 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                    <i class="fas fa-chart-bar text-purple-500"></i> Quick Stats
                </h4>
                <div class="space-y-3">
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="text-sm">Attendance Rate</span>
                            <span class="text-sm font-medium" id="attendance-rate">0%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div id="attendance-bar" class="bg-green-500 h-2 rounded-full" style="width: 0%"></div>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-3">
                        <div class="text-center p-2 bg-green-50 rounded">
                            <div class="text-lg font-bold text-green-600" id="present-percentage">0%</div>
                            <div class="text-xs text-gray-600">Present</div>
                        </div>
                        <div class="text-center p-2 bg-red-50 rounded">
                            <div class="text-lg font-bold text-red-600" id="absent-percentage">0%</div>
                            <div class="text-xs text-gray-600">Absent</div>
                        </div>
                        <div class="text-center p-2 bg-orange-50 rounded">
                            <div class="text-lg font-bold text-orange-600" id="late-percentage">0%</div>
                            <div class="text-xs text-gray-600">Late</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                <h4 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                    <i class="fas fa-history text-teal-500"></i> Last Actions
                </h4>
                <div class="space-y-2 max-h-40 overflow-y-auto" id="action-log">
                    <div class="text-sm p-2 bg-gray-50 rounded">
                        <div class="font-medium">System started</div>
                        <div class="text-xs text-gray-500">Just now</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Toast -->
    <div id="success-toast" class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg hidden transform transition-transform duration-300 translate-y-full">
        <div class="flex items-center gap-3">
            <i class="fas fa-check-circle text-xl"></i>
            <div>
                <div class="font-medium">Attendance saved successfully!</div>
                <div class="text-sm opacity-90" id="toast-message"></div>
            </div>
        </div>
    </div>

    <script>
        // Sample student data
        const students = [
            { id: 1, name: "Alex Johnson", usn: "1CS20CS001", email: "alex.j@university.edu" },
            { id: 2, name: "Maria Garcia", usn: "1CS20CS002", email: "maria.g@university.edu" },
            { id: 3, name: "John Smith", usn: "1CS20CS003", email: "john.s@university.edu" },
            { id: 4, name: "Sarah Wilson", usn: "1CS20CS004", email: "sarah.w@university.edu" },
            { id: 5, name: "David Brown", usn: "1CS20CS005", email: "david.b@university.edu" },
            { id: 6, name: "Emma Davis", usn: "1CS20CS006", email: "emma.d@university.edu" },
            { id: 7, name: "Michael Lee", usn: "1CS20CS007", email: "michael.l@university.edu" },
            { id: 8, name: "Lisa Wang", usn: "1CS20CS008", email: "lisa.w@university.edu" },
            { id: 9, name: "Robert Taylor", usn: "1CS20CS009", email: "robert.t@university.edu" },
            { id: 10, name: "Sophia Martinez", usn: "1CS20CS010", email: "sophia.m@university.edu" }
        ];

        // Attendance state
        let attendanceState = {};
        let actionLog = [];

        // Initialize
        function init() {
            // Set current date
            const now = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('current-date').textContent = now.toLocaleDateString('en-US', options);
            document.getElementById('attendance-date').textContent = now.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
            
            // Initialize attendance state
            students.forEach(student => {
                attendanceState[student.id] = {
                    status: 'not_marked', // 'present', 'absent', 'late', 'not_marked'
                    remarks: '',
                    timestamp: null
                };
            });
            
            renderTable();
            updateStats();
        }

        // Render table
        function renderTable() {
            const tableBody = document.getElementById('attendance-table');
            tableBody.innerHTML = '';
            
            students.forEach(student => {
                const attendance = attendanceState[student.id];
                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50 transition-colors duration-150';
                row.dataset.id = student.id;
                
                // Status badge
                let statusBadge = '';
                if (attendance.status === 'present') {
                    statusBadge = '<span class="px-3 py-1 text-xs font-medium rounded-full text-green-800 bg-green-100">Present ✓</span>';
                } else if (attendance.status === 'absent') {
                    statusBadge = '<span class="px-3 py-1 text-xs font-medium rounded-full text-red-800 bg-red-100">Absent ✗</span>';
                } else if (attendance.status === 'late') {
                    statusBadge = '<span class="px-3 py-1 text-xs font-medium rounded-full text-orange-800 bg-orange-100">Late ⏰</span>';
                } else {
                    statusBadge = '<span class="px-3 py-1 text-xs font-medium rounded-full text-blue-800 bg-blue-100">Not Marked</span>';
                }
                
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-bold text-gray-900">${student.id}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-800 font-bold mr-3">
                                ${student.name.charAt(0)}
                            </div>
                            <div>
                                <div class="text-sm font-medium text-gray-900">${student.name}</div>
                                <div class="text-sm text-gray-500">${student.email}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-mono font-bold text-gray-900">${student.usn}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        ${statusBadge}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <button class="mark-present p-2 rounded-full bg-green-100 text-green-700 hover:bg-green-200 transition-colors ${attendance.status === 'present' ? 'ring-2 ring-green-500' : ''}">
                            <i class="fas fa-check"></i>
                        </button>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <button class="mark-absent p-2 rounded-full bg-red-100 text-red-700 hover:bg-red-200 transition-colors ${attendance.status === 'absent' ? 'ring-2 ring-red-500' : ''}">
                            <i class="fas fa-times"></i>
                        </button>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <button class="mark-late p-2 rounded-full bg-orange-100 text-orange-700 hover:bg-orange-200 transition-colors ${attendance.status === 'late' ? 'ring-2 ring-orange-500' : ''}">
                            <i class="fas fa-clock"></i>
                        </button>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <input type="text" 
                               class="remarks-input w-full px-3 py-1 border rounded text-sm focus:ring-1 focus:ring-blue-200 focus:border-blue-500" 
                               placeholder="Add remark..."
                               value="${attendance.remarks}"
                               data-id="${student.id}">
                    </td>
                `;
                tableBody.appendChild(row);
            });
            
            document.getElementById('total-students').textContent = students.length;
        }

        // Update statistics
        function updateStats() {
            let present = 0, absent = 0, late = 0, marked = 0;
            
            students.forEach(student => {
                const status = attendanceState[student.id].status;
                if (status === 'present') present++;
                if (status === 'absent') absent++;
                if (status === 'late') late++;
                if (status !== 'not_marked') marked++;
            });
            
            // Update counters
            document.getElementById('present-count').textContent = present;
            document.getElementById('absent-count').textContent = absent;
            document.getElementById('late-count').textContent = late;
            document.getElementById('marked-count').textContent = marked;
            document.getElementById('pending-count').textContent = students.length - marked;
            
            // Update percentages
            const presentPercent = students.length > 0 ? Math.round((present / students.length) * 100) : 0;
            const absentPercent = students.length > 0 ? Math.round((absent / students.length) * 100) : 0;
            const latePercent = students.length > 0 ? Math.round((late / students.length) * 100) : 0;
            const attendanceRate = students.length > 0 ? Math.round(((present + late) / students.length) * 100) : 0;
            
            document.getElementById('present-percentage').textContent = `${presentPercent}%`;
            document.getElementById('absent-percentage').textContent = `${absentPercent}%`;
            document.getElementById('late-percentage').textContent = `${latePercent}%`;
            document.getElementById('attendance-rate').textContent = `${attendanceRate}%`;
            document.getElementById('attendance-bar').style.width = `${attendanceRate}%`;
            
            // Update progress bar color based on attendance rate
            const bar = document.getElementById('attendance-bar');
            if (attendanceRate >= 90) bar.className = 'bg-green-500 h-2 rounded-full';
            else if (attendanceRate >= 75) bar.className = 'bg-orange-500 h-2 rounded-full';
            else bar.className = 'bg-red-500 h-2 rounded-full';
        }

        // Add to action log
        function addActionLog(action, studentName = null) {
            const now = new Date();
            const timeString = now.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit', second:'2-digit'});
            
            let message = '';
            if (studentName) {
                message = `${action} for ${studentName}`;
            } else {
                message = action;
            }
            
            actionLog.unshift({
                message: message,
                time: timeString,
                timestamp: now
            });
            
            // Keep only last 5 actions
            if (actionLog.length > 5) {
                actionLog.pop();
            }
            
            // Update log display
            const logContainer = document.getElementById('action-log');
            logContainer.innerHTML = '';
            
            actionLog.forEach(log => {
                const logItem = document.createElement('div');
                logItem.className = 'text-sm p-2 bg-gray-50 rounded';
                logItem.innerHTML = `
                    <div class="font-medium">${log.message}</div>
                    <div class="text-xs text-gray-500">${log.time}</div>
                `;
                logContainer.appendChild(logItem);
            });
        }

        // Show toast notification
        function showToast(message, isSuccess = true) {
            const toast = document.getElementById('success-toast');
            const toastMessage = document.getElementById('toast-message');
            
            toastMessage.textContent = message;
            
            if (isSuccess) {
                toast.className = 'fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg transform transition-transform duration-300';
            } else {
                toast.className = 'fixed bottom-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg transform transition-transform duration-300';
            }
            
            setTimeout(() => {
                toast.className = toast.className.replace('translate-y-0', 'translate-y-full');
            }, 3000);
        }

        // Mark attendance
        function markAttendance(studentId, status) {
            const student = students.find(s => s.id == studentId);
            const prevStatus = attendanceState[studentId].status;
            
            attendanceState[studentId].status = status;
            attendanceState[studentId].timestamp = new Date();
            
            // Add to action log
            if (prevStatus !== status) {
                addActionLog(`Marked as ${status}`, student.name);
            }
            
            renderTable();
            updateStats();
            
            // Auto-save if enabled
            if (document.getElementById('auto-save').checked) {
                saveAttendance(false);
            }
        }

        // Save attendance
        function saveAttendance(showToast = true) {
            // Here you would typically send to server
            // For demo, just show success message
            if (showToast) {
                const markedCount = Object.values(attendanceState).filter(a => a.status !== 'not_marked').length;
                showToast(`${markedCount} students marked. Data saved to database.`);
                addActionLog('Attendance saved to database');
            }
            
            console.log('Attendance saved:', attendanceState);
        }

        // Event listeners
        document.addEventListener('DOMContentLoaded', init);

        // Mark present/absent/late buttons
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('mark-present') || e.target.closest('.mark-present')) {
                const button = e.target.classList.contains('mark-present') ? e.target : e.target.closest('.mark-present');
                const row = button.closest('tr');
                const studentId = row.dataset.id;
                markAttendance(studentId, 'present');
            }
            
            if (e.target.classList.contains('mark-absent') || e.target.closest('.mark-absent')) {
                const button = e.target.classList.contains('mark-absent') ? e.target : e.target.closest('.mark-absent');
                const row = button.closest('tr');
                const studentId = row.dataset.id;
                markAttendance(studentId, 'absent');
            }
            
            if (e.target.classList.contains('mark-late') || e.target.closest('.mark-late')) {
                const button = e.target.classList.contains('mark-late') ? e.target : e.target.closest('.mark-late');
                const row = button.closest('tr');
                const studentId = row.dataset.id;
                markAttendance(studentId, 'late');
            }
        });

        // Remarks input
        document.addEventListener('input', function(e) {
            if (e.target.classList.contains('remarks-input')) {
                const studentId = e.target.dataset.id;
                attendanceState[studentId].remarks = e.target.value;
                
                // Auto-save if enabled
                if (document.getElementById('auto-save').checked) {
                    saveAttendance(false);
                }
            }
        });

        // Bulk actions
        document.getElementById('mark-all-present').addEventListener('click', function() {
            students.forEach(student => {
                markAttendance(student.id, 'present');
            });
            addActionLog('Marked all students as present');
            showToast('All students marked as present');
        });
        
        document.getElementById('mark-all-absent').addEventListener('click', function() {
            students.forEach(student => {
                markAttendance(student.id, 'absent');
            });
            addActionLog('Marked all students as absent');
            showToast('All students marked as absent');
        });
        
        document.getElementById('clear-all').addEventListener('click', function() {
            students.forEach(student => {
                markAttendance(student.id, 'not_marked');
            });
            addActionLog('Cleared all attendance marks');
            showToast('All attendance marks cleared');
        });
        
        document.getElementById('save-attendance').addEventListener('click', function() {
            saveAttendance(true);
        });

        // Initialize action log
        addActionLog('Attendance system started');
    </script>
</body>
</html>