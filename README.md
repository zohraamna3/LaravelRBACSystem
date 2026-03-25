# LaravelRBACSystem

A Laravel project implementing a **Custom Role-Based Access Control (RBAC) system** with user registration, role & permission management, and role-based UI rendering.

## **Project Description**

This project demonstrates a **Custom RBAC system** built using Laravel. It allows:

- Users to register and automatically login after signup.
- Admin to assign roles and permissions.
- Middleware to protect routes based on roles & permissions.
- Display UI elements dynamically based on assigned roles.

## **Key Features**

### **User Management**
- User registration with automatic login.
- Redirect users to dashboard after login.
- Display UI elements based on roles & permissions.

### **Admin Functionalities**
- Assign roles to users.
- Automatic assignment of permissions based on roles.

### **Middleware & Route Protection**
- Custom middleware to restrict access.
- Middleware registered in `app.php`.
- Routes protected to ensure only authorized users can access specific features.
