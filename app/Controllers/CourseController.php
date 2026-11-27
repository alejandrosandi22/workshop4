<?php

final class CourseController extends Controller
{
    public function index(): void
    {
        $this->requireLogin();
        $this->render('courses/index', ['courses' => Course::all()]);
    }

    public function create(): void
    {
        $this->requireLogin();
        $this->render('courses/create', [
            'course' => $this->emptyCourse(),
            'careers' => Career::all(),
            'error' => '',
        ]);
    }

    public function store(): void
    {
        $this->requireLogin();
        $course = $this->courseFromRequest();

        $error = Course::validate($course);
        if ($error === '' && !Course::create($course)) {
            $error = 'No se pudo crear el curso. Revise que el código no esté repetido.';
        }

        if ($error !== '') {
            $this->render('courses/create', [
                'course' => $course,
                'careers' => Career::all(),
                'error' => $error,
            ]);
            return;
        }

        $this->redirect('/courses');
    }

    public function edit(string $id): void
    {
        $this->requireLogin();
        $course = Course::find((int) $id);
        if ($course === null) {
            $this->redirect('/courses');
        }

        $this->render('courses/edit', [
            'course' => $course,
            'careers' => Career::all(),
            'error' => '',
        ]);
    }

    public function update(string $id): void
    {
        $this->requireLogin();
        if (Course::find((int) $id) === null) {
            $this->redirect('/courses');
        }

        $course = $this->courseFromRequest();
        $error = Course::validate($course);
        if ($error === '' && !Course::update((int) $id, $course)) {
            $error = 'No se pudo actualizar el curso. Revise que el código no esté repetido.';
        }

        if ($error !== '') {
            $this->render('courses/edit', [
                'course' => $course + ['id' => (int) $id],
                'careers' => Career::all(),
                'error' => $error,
            ]);
            return;
        }

        $this->redirect('/courses');
    }

    public function destroy(string $id): void
    {
        $this->requireLogin();
        Course::delete((int) $id);
        $this->redirect('/courses');
    }

    private function courseFromRequest(): array
    {
        return [
            'name' => trim($_POST['name'] ?? ''),
            'code' => trim($_POST['code'] ?? ''),
            'career_id' => (int) ($_POST['career_id'] ?? 0),
            'credits' => (int) ($_POST['credits'] ?? 0),
            'description' => trim($_POST['description'] ?? ''),
        ];
    }

    private function emptyCourse(): array
    {
        return ['name' => '', 'code' => '', 'career_id' => 0, 'credits' => '', 'description' => ''];
    }
}
