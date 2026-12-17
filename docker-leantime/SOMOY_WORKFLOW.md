# Somoy Workflow

Somoy uses Leantime's existing users, projects, tasks, comments, files and permissions.
The customization keeps the original screens and adds the required task workflow.

## Roles

- Admin or Owner: creates projects, manages users and assigns work.
- Employee: logs in with an individual account, sees assigned work, updates statuses, comments and uploads files.

All users use the same login page. The role controls what each user can do after login.

To add an employee from the application:

1. Log in as Admin.
2. Open `Company` and then `User Management`.
3. Select `Add User`.
4. Choose the `Editor` role and assign the user to the required project.
5. Send the invitation or copy the invitation link.

The local application can also create an account from the command line. Replace the example values:

```bash
docker compose exec leantime php /var/www/html/bin/leantime user:add --email=employee@example.com --password=change-this-password --role=editor --first-name=Employee --last-name=One
```

## Project Flow

1. Admin creates a project.
2. Admin adds employees to the project's Team list.
3. Admin creates a task.
4. Admin selects an employee in the assignee field.
5. Admin sets the priority, start date and due date.
6. The employee logs in and works from the dashboard.
7. The employee moves the task through the status columns and posts updates in the task discussion.
8. The team stores project documents in the project Files area or on the task Files tab.

An employee cannot assign a task to another employee. If an employee tries to change the assignee, the application restores the previous assignee or keeps the task with that employee.

## Task Statuses

The application uses these four visible statuses:

- To Do: work has not started.
- In Progress: the employee is working on it.
- Under Review: the work is ready for checking.
- Completed: the work is finished.

Archived remains an internal non-board status so old work can be hidden without deleting its history.

The workflow is applied when the container starts and when a new project is created. Existing `Blocked` tasks are moved to `Under Review`.

## Progress Dashboard

The Somoy progress widget is shown on the existing dashboard. It displays:

- Completed: tasks with the Completed or Archived status.
- Pending: tasks that are not completed.
- Overdue: pending tasks whose due date is before the current date.

Admins see counts across all projects. Employees see counts for their own assigned tasks.

## Rebuild After Changes

Run these commands from the `docker-leantime` directory:

```bash
docker compose up -d --build
```

The application is available at `http://localhost:8080`.
