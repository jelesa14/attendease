
<?php

class App
{
    protected string $controller = 'Dashboard';
    protected string $method = 'index';
    protected array $params = [];

    public function __construct()
    {
        $url = trim($_GET['url'] ?? '', '/');

        $urlParts = $url === '' ? [] : explode('/', $url);

        // Get controller name
        if (!empty($urlParts[0])) {

            $controllerName = match (strtolower($urlParts[0])) {
                'auth' => 'AuthController',
                'student' => 'StudentController',
                'instructor' => 'InstructorController',
                'course' => 'CourseController',
                'section' => 'SectionController',
                'subject' => 'SubjectController',
                'class-schedule' => 'ClassScheduleController',
                'enrollment' => 'EnrollmentController',
                'student-attendance' => 'StudentAttendanceController',
                'instructor-attendance' => 'InstructorAttendanceController',
                'attendance' => 'AttendanceController',
                'attendance-reports' => 'AttendanceReportController',
                default => ucfirst($urlParts[0])
            };

            if (!preg_match('/^[A-Za-z][A-Za-z0-9_]*$/', $controllerName)) {
                http_response_code(404);
                exit('404 - Invalid controller.');
            }

            $controllerFile = __DIR__ .
                '/../controllers/' . $controllerName . '.php';

            if (!file_exists($controllerFile)) {
                http_response_code(404);
                exit('404 - Controller not found.');
            }

            $this->controller = $controllerName;
        }

        require_once __DIR__ .
            '/../controllers/' . $this->controller . '.php';

        $controller = new $this->controller();

        // Get method name
        if (!empty($urlParts[1])) {

            $methodName = $urlParts[1];

            if (
                method_exists($controller, $methodName) &&
                (new ReflectionMethod($controller, $methodName))->isPublic() &&
                !str_starts_with($methodName, '__')
            ) {
                $this->method = $methodName;
            } else {
                http_response_code(404);
                exit('404 - Method not found.');
            }
        }

        // Get URL parameters
        $this->params = array_slice($urlParts, 2);

        // Execute controller method
        call_user_func_array(
            [$controller, $this->method],
            $this->params
        );
    }
}
