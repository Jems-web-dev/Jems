<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Attendance System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar {
            width: 280px;
            transition: all 0.3s ease;
        }
        
        .main-content {
            margin-left: 280px;
            transition: all 0.3s ease;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                position: fixed;
                z-index: 50;
                height: 100vh;
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 40;
            }
            
            .sidebar-overlay.active {
                display: block;
            }
        }
        
        .class-item:hover {
            background: #f3f4f6;
        }
        
        .class-item.active {
            background: #dbeafe;
            border-left: 4px solid #3b82f6;
        }
        
        .attendance-chart-bar {
            height: 4px;
            border-radius: 2px;
            margin: 2px 0;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Mobile Sidebar Overlay -->
    <div id="sidebar-overlay" class="sidebar-overlay"></div>
    
    <!-- Sidebar -->
    <div class="sidebar bg-white border-r border-gray-200 min-h-screen fixed top-0 left-0 overflow-y-auto">
        <!-- Header -->
        <div class="p-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-clipboard-check text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="font-bold text-gray-800 text-lg">Attendance Pro</h1>
                        <p class="text-xs text-gray-500">All Classes</p>
                    </div>
                </div>
                <button id="close-sidebar" class="md:hidden text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <!-- Today's Date -->
            <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                <div class="text-sm text-gray-600">Today</div>
                <div class="font-medium" id="current-date">Loading...</div>
            </div>
        </div>
        
        <!-- Search -->
        <div class="p-4 border-b border-gray-200">
            <div class="relative">
                <input type="text" 
                       placeholder="Search classes..." 
                       class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-200 focus:border-blue-500">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
        </div>
        
        <!-- Filters -->
        <div class="p-4 border-b border-gray-200">
            <div class="flex flex-wrap gap-2">
                <button class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                    All
                </button>
                <button class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm hover:bg-gray-200">
                    CS Dept
                </button>
                <button class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm hover:bg-gray-200">
                    EC Dept
                </button>
                <button class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm hover:bg-gray-200">
                    Active
                </button>
            </div>
        </div>
        
        <!-- Class List -->
        <div class="p-4">
            <div class="flex justify-between items-center mb-3">
                <h2 class="font-bold text-gray-800">All Classes</h2>
                <span class="text-sm text-gray-500 bg-gray-100 px-2 py-1 rounded" id="class-count">0</span>
            </div>
            
            <div class="space-y-2" id="class-list">
                <!-- Classes will be loaded here -->
            </div>
        </div>
        
        <!-- Stats -->
        <div class="p-4 border-t border-gray-200 mt-4">
            <h3 class="font-medium text-gray-700 mb-3">Summary</h3>
            <div class="space-y-3">
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Total Students</span>
                        <span class="font-bold" id="total-students">0</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" id="total-students-bar" style="width: 0%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Avg. Attendance</span>
                        <span class="font-bold text-green-600" id="avg-attendance">0%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-600 h-2 rounded-full" id="avg-attendance-bar" style="width: 0%"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="p-4 border-t border-gray-200">
            <button class="w-full py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center justify-center gap-2">
                <i class="fas fa-plus"></i> Add New Class
            </button>
            <button class="w-full py-2 border border-gray-300 rounded-lg hover:bg-gray-50 mt-2 flex items-center justify-center gap-2">
                <i class="fas fa-file-export"></i> Export All
            </button>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <header class="bg-white border-b border-gray-200 sticky top-0 z-30">
            <div class="px-6 py-4">
                <div class="flex justify-between items-center">
                    <div class="flex items-center">
                        <button id="menu-toggle" class="md:hidden mr-4 text-gray-600 hover:text-gray-800">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-800">Class Attendance</h1>
                            <p class="text-gray-600" id="selected-class-info">Select a class to view attendance</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-4">
                        <!-- Notification -->
                        <div class="relative">
                            <button class="p-2 text-gray-600 hover:text-gray-800">
                                <i class="fas fa-bell text-xl"></i>
                                <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                            </button>
                        </div>
                        
                        <!-- User Profile -->
                        <div class="flex items-center gap-3">
                            <div class="text-right hidden md:block">
                                <div class="font-medium">Prof. John Smith</div>
                                <div class="text-sm text-gray-500">Computer Science</div>
                            </div>
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                <span class="text-blue-800 font-bold">JS</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        
        <!-- Content Area -->
        <main class="p-6">
            <!-- Selected Class Dashboard -->
            <div id="no-class-selected" class="text-center py-16">
                <div class="w-24 h-24 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-clipboard-check text-blue-600 text-3xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-800 mb-3">No Class Selected</h2>
                <p class="text-gray-600 max-w-md mx-auto mb-8">
                    Select a class from the sidebar to view and manage attendance records.
                    You can take attendance, view history, and generate reports.
                </p>
                <div class="flex justify-center gap-4">
                    <button class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center gap-2">
                        <i class="fas fa-plus"></i> Create New Class
                    </button>
                    <button class="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 flex items-center gap-2">
                        <i class="fas fa-question-circle"></i> View Help
                    </button>
                </div>
            </div>
            
            <!-- Class Dashboard (Visible when class is selected) -->
            <div id="class-dashboard" class="hidden">
                <!-- Class Header -->
                <div class="mb-8">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
                        <div>
                            <h2 id="class-name" class="text-3xl font-bold text-gray-800">Class Name</h2>
                            <div class="flex flex-wrap gap-4 mt-2">
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-hashtag mr-2"></i>
                                    <span id="class-code">Code</span>
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-building mr-2"></i>
                                    <span id="class-dept">Department</span>
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-users mr-2"></i>
                                    <span id="class-students">0 students</span>
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-map-marker-alt mr-2"></i>
                                    <span id="class-room">Room</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex gap-3">
                            <button class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 flex items-center gap-2">
                                <i class="fas fa-clipboard-check"></i> Take Attendance
                            </button>
                            <button class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 flex items-center gap-2">
                                <i class="fas fa-edit"></i> Edit Class
                            </button>
                        </div>
                    </div>
                    
                    <!-- Quick Stats -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="bg-white p-4 rounded-lg border border-gray-200">
                            <div class="text-sm text-gray-500 mb-1">Today's Attendance</div>
                            <div class="text-2xl font-bold text-green-600" id="today-attendance">0%</div>
                            <div class="text-xs text-gray-500 mt-1" id="attendance-count">0/0 students</div>
                        </div>
                        <div class="bg-white p-4 rounded-lg border border-gray-200">
                            <div class="text-sm text-gray-500 mb-1">Monthly Average</div>
                            <div class="text-2xl font-bold text-blue-600" id="monthly-average">0%</div>
                            <div class="text-xs text-gray-500 mt-1">This month</div>
                        </div>
                        <div class="bg-white p-4 rounded-lg border border-gray-200">
                            <div class="text-sm text-gray-500 mb-1">Lowest Attendance</div>
                            <div class="text-2xl font-bold text-orange-600" id="lowest-attendance">0%</div>
                            <div class="text-xs text-gray-500 mt-1" id="lowest-date">Date</div>
                        </div>
                        <div class="bg-white p-4 rounded-lg border border-gray-200">
                            <div class="text-sm text-gray-500 mb-1">Total Sessions</div>
                            <div class="text-2xl font-bold text-purple-600" id="total-sessions">0</div>
                            <div class="text-xs text-gray-500 mt-1">This semester</div>
                        </div>
                    </div>
                </div>
                
                <!-- Attendance Actions -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Quick Actions</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <button class="p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors text-center">
                            <i class="fas fa-user-check text-blue-600 text-2xl mb-2"></i>
                            <div class="font-medium">Take Attendance</div>
                            <div class="text-sm text-gray-500">Mark today</div>
                        </button>
                        <button class="p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors text-center">
                            <i class="fas fa-history text-green-600 text-2xl mb-2"></i>
                            <div class="font-medium">View History</div>
                            <div class="text-sm text-gray-500">Past records</div>
                        </button>
                        <button class="p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors text-center">
                            <i class="fas fa-chart-bar text-purple-600 text-2xl mb-2"></i>
                            <div class="font-medium">Reports</div>
                            <div class="text-sm text-gray-500">Generate</div>
                        </button>
                        <button class="p-4 bg-orange-50 rounded-lg hover:bg-orange-100 transition-colors text-center">
                            <i class="fas fa-print text-orange-600 text-2xl mb-2"></i>
                            <div class="font-medium">Print</div>
                            <div class="text-sm text-gray-500">All records</div>
                        </button>
                    </div>
                </div>
                
                <!-- Recent Attendance -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-xl font-bold text-gray-800">Recent Attendance Records</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Day</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Present</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Absent</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Late</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Percentage</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200" id="attendance-records">
                                <!-- Records will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-4 border-t border-gray-200 text-center">
                        <button class="text-blue-600 hover:text-blue-800 font-medium">
                            View All Records →
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Sample class data
        const classesData = [
            {
                id: 1,
                name: "Data Structures & Algorithms",
                code: "CS501",
                department: "Computer Science",
                semester: "Semester 5",
                room: "CS-301",
                students: 48,
                schedule: "Mon, Wed, Fri 9:00-10:30",
                attendanceRate: 95,
                instructor: "Prof. John Smith",
                color: "blue",
                todayAttendance: 45,
                monthlyAverage: 92,
                lowestAttendance: 78,
                totalSessions: 42
            },
            {
                id: 2,
                name: "Database Systems",
                code: "CS502",
                department: "Computer Science",
                semester: "Semester 5",
                room: "CS-302",
                students: 52,
                schedule: "Tue, Thu 10:00-11:30",
                attendanceRate: 92,
                instructor: "Prof. Maria Garcia",
                color: "green",
                todayAttendance: 48,
                monthlyAverage: 90,
                lowestAttendance: 82,
                totalSessions: 38
            },
            {
                id: 3,
                name: "Operating Systems",
                code: "CS503",
                department: "Computer Science",
                semester: "Semester 6",
                room: "CS-401",
                students: 46,
                schedule: "Tue, Thu 2:00-3:30",
                attendanceRate: 94,
                instructor: "Prof. Alex Johnson",
                color: "purple",
                todayAttendance: 43,
                monthlyAverage: 91,
                lowestAttendance: 85,
                totalSessions: 40
            },
            {
                id: 4,
                name: "Digital Electronics",
                code: "EC301",
                department: "Electronics",
                semester: "Semester 3",
                room: "EC-205",
                students: 42,
                schedule: "Tue, Thu 11:00-12:30",
                attendanceRate: 88,
                instructor: "Prof. Sarah Wilson",
                color: "orange",
                todayAttendance: 38,
                monthlyAverage: 86,
                lowestAttendance: 72,
                totalSessions: 36
            },
            {
                id: 5,
                name: "Network Theory",
                code: "EC302",
                department: "Electronics",
                semester: "Semester 3",
                room: "EC-210",
                students: 45,
                schedule: "Fri 1:00-4:00",
                attendanceRate: 90,
                instructor: "Dr. James Brown",
                color: "red",
                todayAttendance: 41,
                monthlyAverage: 88,
                lowestAttendance: 79,
                totalSessions: 35
            },
            {
                id: 6,
                name: "Thermodynamics",
                code: "ME401",
                department: "Mechanical",
                semester: "Semester 4",
                room: "ME-102",
                students: 38,
                schedule: "Mon, Wed 2:00-3:30",
                attendanceRate: 65,
                instructor: "Prof. Robert Taylor",
                color: "yellow",
                todayAttendance: 25,
                monthlyAverage: 68,
                lowestAttendance: 55,
                totalSessions: 30
            }
        ];

        // Sample attendance records
        const attendanceRecords = [
            { date: "2024-01-15", day: "Monday", present: 45, absent: 3, late: 2, percentage: 94 },
            { date: "2024-01-12", day: "Friday", present: 42, absent: 6, late: 1, percentage: 88 },
            { date: "2024-01-10", day: "Wednesday", present: 44, absent: 4, late: 3, percentage: 92 },
            { date: "2024-01-08", day: "Monday", present: 46, absent: 2, late: 1, percentage: 96 },
            { date: "2024-01-05", day: "Friday", present: 41, absent: 7, late: 2, percentage: 86 }
        ];

        // Current selected class
        let selectedClassId = null;

        // Initialize
        function init() {
            // Set current date
            const now = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('current-date').textContent = now.toLocaleDateString('en-US', options);
            
            // Load class list
            renderClassList();
            
            // Update stats
            updateStats();
            
            // Set up event listeners
            setupEventListeners();
        }

        // Render class list in sidebar
        function renderClassList() {
            const classList = document.getElementById('class-list');
            classList.innerHTML = '';
            
            classesData.forEach(cls => {
                const item = document.createElement('div');
                item.className = `class-item p-3 rounded-lg cursor-pointer transition-colors ${selectedClassId === cls.id ? 'active' : ''}`;
                item.dataset.id = cls.id;
                
                // Color dot
                const colorMap = {
                    blue: 'bg-blue-500',
                    green: 'bg-green-500',
                    purple: 'bg-purple-500',
                    orange: 'bg-orange-500',
                    red: 'bg-red-500',
                    yellow: 'bg-yellow-500'
                };
                
                item.innerHTML = `
                    <div class="flex items-start">
                        <div class="w-10 h-10 ${colorMap[cls.color]} rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                            <span class="text-white font-bold">${cls.code.substring(0, 2)}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="font-medium text-gray-800 truncate">${cls.name}</div>
                            <div class="text-sm text-gray-600 mt-1">${cls.code} • ${cls.department}</div>
                            <div class="flex items-center mt-2">
                                <div class="text-xs text-gray-500">
                                    <i class="fas fa-users mr-1"></i>${cls.students} students
                                </div>
                                <div class="ml-3 text-xs font-medium ${cls.attendanceRate >= 90 ? 'text-green-600' : cls.attendanceRate >= 75 ? 'text-orange-600' : 'text-red-600'}">
                                    ${cls.attendanceRate}% attendance
                                </div>
                            </div>
                        </div>
                        <div class="ml-2 text-gray-400">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </div>
                `;
                
                // Add click event
                item.addEventListener('click', () => selectClass(cls.id));
                
                classList.appendChild(item);
            });
            
            // Update count
            document.getElementById('class-count').textContent = classesData.length;
        }

        // Select a class
        function selectClass(classId) {
            selectedClassId = classId;
            const cls = classesData.find(c => c.id === classId);
            
            if (cls) {
                // Update sidebar selection
                renderClassList();
                
                // Show class dashboard
                document.getElementById('no-class-selected').classList.add('hidden');
                document.getElementById('class-dashboard').classList.remove('hidden');
                
                // Update top bar info
                document.getElementById('selected-class-info').textContent = 
                    `${cls.name} • ${cls.code} • ${cls.department}`;
                
                // Update class header
                document.getElementById('class-name').textContent = cls.name;
                document.getElementById('class-code').textContent = cls.code;
                document.getElementById('class-dept').textContent = cls.department;
                document.getElementById('class-students').textContent = `${cls.students} students`;
                document.getElementById('class-room').textContent = `Room ${cls.room}`;
                
                // Update stats
                const todayPercent = Math.round((cls.todayAttendance / cls.students) * 100);
                document.getElementById('today-attendance').textContent = `${todayPercent}%`;
                document.getElementById('attendance-count').textContent = `${cls.todayAttendance}/${cls.students} students`;
                document.getElementById('monthly-average').textContent = `${cls.monthlyAverage}%`;
                document.getElementById('lowest-attendance').textContent = `${cls.lowestAttendance}%`;
                document.getElementById('lowest-date').textContent = "Jan 10, 2024";
                document.getElementById('total-sessions').textContent = cls.totalSessions;
                
                // Load attendance records
                renderAttendanceRecords();
                
                // Close sidebar on mobile
                if (window.innerWidth < 768) {
                    closeSidebar();
                }
            }
        }

        // Render attendance records
        function renderAttendanceRecords() {
            const container = document.getElementById('attendance-records');
            container.innerHTML = '';
            
            attendanceRecords.forEach(record => {
                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50';
                
                // Calculate percentage color
                let percentColor = 'text-green-600';
                if (record.percentage < 90) percentColor = 'text-orange-600';
                if (record.percentage < 75) percentColor = 'text-red-600';
                
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-medium">${record.date}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-gray-900">${record.day}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-medium text-green-600">${record.present}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-medium text-red-600">${record.absent}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-medium text-orange-600">${record.late}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-bold ${percentColor}">${record.percentage}%</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <button class="px-3 py-1 text-sm bg-blue-100 text-blue-700 rounded hover:bg-blue-200">
                            View
                        </button>
                        <button class="px-3 py-1 text-sm border border-gray-300 rounded ml-2 hover:bg-gray-50">
                            Edit
                        </button>
                    </td>
                `;
                container.appendChild(row);
            });
        }

        // Update overall stats
        function updateStats() {
            const totalStudents = classesData.reduce((sum, cls) => sum + cls.students, 0);
            const avgAttendance = Math.round(classesData.reduce((sum, cls) => sum + cls.attendanceRate, 0) / classesData.length);
            
            document.getElementById('total-students').textContent = totalStudents;
            document.getElementById('avg-attendance').textContent = `${avgAttendance}%`;
            
            // Update progress bars
            const maxStudents = 300; // Max for visualization
            const studentPercent = Math.min(100, (totalStudents / maxStudents) * 100);
            document.getElementById('total-students-bar').style.width = `${studentPercent}%`;
            document.getElementById('avg-attendance-bar').style.width = `${avgAttendance}%`;
        }

        // Setup event listeners
        function setupEventListeners() {
            // Mobile menu toggle
            document.getElementById('menu-toggle').addEventListener('click', toggleSidebar);
            document.getElementById('close-sidebar').addEventListener('click', closeSidebar);
            document.getElementById('sidebar-overlay').addEventListener('click', closeSidebar);
            
            // Search functionality
            const searchInput = document.querySelector('input[placeholder="Search classes..."]');
            searchInput.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                const items = document.querySelectorAll('.class-item');
                
                items.forEach(item => {
                    const text = item.textContent.toLowerCase();
                    if (text.includes(searchTerm)) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
            
            // Take attendance button
            document.addEventListener('click', function(e) {
                if (e.target.closest('.p-4.bg-blue-50') || e.target.closest('.px-4.py-2.bg-green-500')) {
                    if (selectedClassId) {
                        const cls = classesData.find(c => c.id === selectedClassId);
                        alert(`Taking attendance for ${cls.name} (${cls.code})\n\nThis would open the attendance marking interface.`);
                    } else {
                        alert('Please select a class first');
                    }
                }
            });
        }

        // Toggle sidebar on mobile
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }

        // Close sidebar on mobile
        function closeSidebar() {
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        }

        // Initialize on load
        document.addEventListener('DOMContentLoaded', init);
        
        // Auto-select first class on load (optional)
        setTimeout(() => {
            if (classesData.length > 0 && !selectedClassId) {
                selectClass(classesData[0].id);
            }
        }, 100);
    </script>
</body>
</html>