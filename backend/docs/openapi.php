<?php

use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *     title="RaftBook API",
 *     version="1.2.0",
 *     description="REST API for RaftBook with JWT authentication and role-based authorization."
 * )
 *
 * @OA\Server(
 *     url="http://127.0.0.1:8000"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT"
 * )
 */
class OpenApiDocumentation
{
    // AUTHENTICATION

    /**
     * @OA\Post(
     *     path="/api/register",
     *     summary="Register a new customer",
     *     tags={"Authentication"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"full_name","email","password"},
     *             @OA\Property(property="full_name", type="string", example="Test Customer"),
     *             @OA\Property(property="email", type="string", example="newcustomer@example.com"),
     *             @OA\Property(property="password", type="string", format="password", minLength=8)
     *         )
     *     ),
     *     @OA\Response(response=201, description="Registration successful"),
     *     @OA\Response(response=400, description="Invalid registration data"),
     *     @OA\Response(response=409, description="Email is already registered"),
     *     @OA\Response(response=500, description="Server error")
     * )
     */
    public function register() {}

    /**
     * @OA\Post(
     *     path="/api/login",
     *     summary="Login and generate JWT token",
     *     tags={"Authentication"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email","password"},
     *             @OA\Property(property="email", type="string", example="customer@example.com"),
     *             @OA\Property(property="password", type="string", format="password")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Login successful",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Login successful!"),
     *             @OA\Property(property="token", type="string"),
     *             @OA\Property(
     *                 property="user",
     *                 type="object",
     *                 @OA\Property(property="user_id", type="integer"),
     *                 @OA\Property(property="full_name", type="string"),
     *                 @OA\Property(property="email", type="string"),
     *                 @OA\Property(property="role", type="string", enum={"customer","admin"})
     *             )
     *         )
     *     ),
     *     @OA\Response(response=400, description="Email and password are required"),
     *     @OA\Response(response=401, description="Invalid email or password"),
     *     @OA\Response(response=500, description="Server error")
     * )
     */
    public function login() {}

    /**
     * @OA\Get(
     *     path="/api/me",
     *     summary="Get current authenticated user",
     *     tags={"Authentication"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(response=200, description="Current user information"),
     *     @OA\Response(response=401, description="Invalid or missing token"),
     *     @OA\Response(response=500, description="Server error")
     * )
     */
    public function getCurrentUser() {}


    // TOURS

    /**
     * @OA\Get(
     *     path="/api/tours",
     *     summary="Get all tours",
     *     tags={"Tours"},
     *     @OA\Response(response=200, description="List of tours"),
     *     @OA\Response(response=500, description="Server error")
     * )
     */
    public function getTours() {}

    /**
     * @OA\Get(
     *     path="/api/tours/{id}",
     *     summary="Get tour by ID",
     *     tags={"Tours"},
     *     @OA\Parameter(
     *         name="id", in="path", required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Tour details"),
     *     @OA\Response(response=404, description="Tour not found"),
     *     @OA\Response(response=500, description="Server error"),
     *     @OA\Response(response=400, description="Invalid ID or request data")
     * )
     */
    public function getTourById() {}

    /**
     * @OA\Post(
     *     path="/api/tours",
     *     summary="Create a tour - Admin only",
     *     tags={"Tours"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"category_id","title","price"},
     *             @OA\Property(property="category_id", type="integer", example=1),
     *             @OA\Property(property="title", type="string", example="New Rafting Tour"),
     *             @OA\Property(property="description", type="string", example="Adventure on the Tara River"),
     *             @OA\Property(property="price", type="number", example=80),
     *             @OA\Property(property="duration", type="string", example="4 hours"),
     *             @OA\Property(property="location", type="string", example="Foca")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Tour created"),
     *     @OA\Response(response=400, description="Invalid tour data"),
     *     @OA\Response(response=401, description="Authentication required"),
     *     @OA\Response(response=403, description="Admin access required"),
     *     @OA\Response(response=500, description="Server error"),
     *     @OA\Response(response=409, description="Record conflict")
     * )
     */
    public function createTour() {}

    /**
     * @OA\Put(
     *     path="/api/tours/{id}",
     *     summary="Update a tour - Admin only",
     *     tags={"Tours"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id", in="path", required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="title", type="string", example="Updated Tour"),
     *             @OA\Property(property="price", type="number", example=90),
     *             @OA\Property(property="description", type="string"),
     *             @OA\Property(property="category_id", type="integer"),
     *             @OA\Property(property="duration", type="string"),
     *             @OA\Property(property="location", type="string")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Tour updated"),
     *     @OA\Response(response=400, description="Invalid data"),
     *     @OA\Response(response=401, description="Authentication required"),
     *     @OA\Response(response=403, description="Admin access required"),
     *     @OA\Response(response=404, description="Tour not found"),
     *     @OA\Response(response=500, description="Server error"),
     *     @OA\Response(response=409, description="Record conflict")
     * )
     */
    public function updateTour() {}

    /**
     * @OA\Patch(
     *     path="/api/tours/{id}",
     *     summary="Update a tour - Admin only",
     *     tags={"Tours"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id", in="path", required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="title", type="string", example="Updated Tour"),
     *             @OA\Property(property="price", type="number", example=90),
     *             @OA\Property(property="description", type="string"),
     *             @OA\Property(property="category_id", type="integer"),
     *             @OA\Property(property="duration", type="string"),
     *             @OA\Property(property="location", type="string")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Tour updated"),
     *     @OA\Response(response=400, description="Invalid data"),
     *     @OA\Response(response=401, description="Authentication required"),
     *     @OA\Response(response=403, description="Admin access required"),
     *     @OA\Response(response=404, description="Tour not found"),
     *     @OA\Response(response=500, description="Server error"),
     *     @OA\Response(response=409, description="Record conflict")
     * )
     */
    public function updateTourPatch() {}

    /**
     * @OA\Delete(
     *     path="/api/tours/{id}",
     *     summary="Delete a tour - Admin only",
     *     tags={"Tours"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id", in="path", required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Tour deleted"),
     *     @OA\Response(response=401, description="Authentication required"),
     *     @OA\Response(response=403, description="Admin access required"),
     *     @OA\Response(response=404, description="Tour not found"),
     *     @OA\Response(response=500, description="Server error"),
     *     @OA\Response(response=400, description="Invalid ID or request data"),
     *     @OA\Response(response=409, description="Record is used by another record")
     * )
     */
    public function deleteTour() {}


    // CATEGORIES

    /**
     * @OA\Get(
     *     path="/api/categories",
     *     summary="Get all categories",
     *     tags={"Categories"},
     *     @OA\Response(response=200, description="List of categories"),
     *     @OA\Response(response=500, description="Server error")
     * )
     */
    public function getCategories() {}

    /**
     * @OA\Get(
     *     path="/api/categories/{id}",
     *     summary="Get category by ID",
     *     tags={"Categories"},
     *     @OA\Parameter(
     *         name="id", in="path", required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Category details"),
     *     @OA\Response(response=404, description="Category not found"),
     *     @OA\Response(response=500, description="Server error"),
     *     @OA\Response(response=400, description="Invalid ID or request data")
     * )
     */
    public function getCategoryById() {}

    /**
     * @OA\Post(
     *     path="/api/categories",
     *     summary="Create a category - Admin only",
     *     tags={"Categories"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name"},
     *             @OA\Property(property="name", type="string", example="Camping"),
     *             @OA\Property(property="description", type="string", example="Outdoor camping adventures")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Category created"),
     *     @OA\Response(response=400, description="Invalid data"),
     *     @OA\Response(response=401, description="Authentication required"),
     *     @OA\Response(response=403, description="Admin access required"),
     *     @OA\Response(response=500, description="Server error"),
     *     @OA\Response(response=409, description="Record conflict")
     * )
     */
    public function createCategory() {}

    /**
     * @OA\Put(
     *     path="/api/categories/{id}",
     *     summary="Update a category - Admin only",
     *     tags={"Categories"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id", in="path", required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string"),
     *             @OA\Property(property="description", type="string")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Category updated"),
     *     @OA\Response(response=400, description="Invalid data"),
     *     @OA\Response(response=401, description="Authentication required"),
     *     @OA\Response(response=403, description="Admin access required"),
     *     @OA\Response(response=404, description="Category not found"),
     *     @OA\Response(response=500, description="Server error"),
     *     @OA\Response(response=409, description="Record conflict")
     * )
     */
    public function updateCategory() {}

    /**
     * @OA\Patch(
     *     path="/api/categories/{id}",
     *     summary="Update a category - Admin only",
     *     tags={"Categories"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id", in="path", required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string"),
     *             @OA\Property(property="description", type="string")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Category updated"),
     *     @OA\Response(response=400, description="Invalid data"),
     *     @OA\Response(response=401, description="Authentication required"),
     *     @OA\Response(response=403, description="Admin access required"),
     *     @OA\Response(response=404, description="Category not found"),
     *     @OA\Response(response=500, description="Server error"),
     *     @OA\Response(response=409, description="Record conflict")
     * )
     */
    public function updateCategoryPatch() {}

    /**
     * @OA\Delete(
     *     path="/api/categories/{id}",
     *     summary="Delete a category - Admin only",
     *     tags={"Categories"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id", in="path", required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Category deleted"),
     *     @OA\Response(response=401, description="Authentication required"),
     *     @OA\Response(response=403, description="Admin access required"),
     *     @OA\Response(response=404, description="Category not found"),
     *     @OA\Response(response=500, description="Server error"),
     *     @OA\Response(response=400, description="Invalid ID or request data"),
     *     @OA\Response(response=409, description="Record is used by another record")
     * )
     */
    public function deleteCategory() {}


    // BOOKINGS

    /**
     * @OA\Get(
     *     path="/api/bookings",
     *     summary="Get bookings",
     *     description="Customers can view their own bookings. Administrators can view all bookings.",
     *     tags={"Bookings"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(response=200, description="List of bookings"),
     *     @OA\Response(response=401, description="Authentication required"),
     *     @OA\Response(response=500, description="Server error")
     * )
     */
    public function getBookings() {}

    /**
     * @OA\Get(
     *     path="/api/bookings/{id}",
     *     summary="Get booking by ID",
     *     tags={"Bookings"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id", in="path", required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Booking details"),
     *     @OA\Response(response=401, description="Authentication required"),
     *     @OA\Response(response=403, description="Access denied"),
     *     @OA\Response(response=404, description="Booking not found"),
     *     @OA\Response(response=500, description="Server error"),
     *     @OA\Response(response=400, description="Invalid ID or request data")
     * )
     */
    public function getBookingById() {}

    /**
     * @OA\Post(
     *     path="/api/bookings",
     *     summary="Create a booking",
     *     description="User ID is obtained from the authenticated user. Initial status is pending.",
     *     tags={"Bookings"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"tour_id","booking_date","participants"},
     *             @OA\Property(property="tour_id", type="integer", example=1),
     *             @OA\Property(property="booking_date", type="string", format="date", example="2027-06-15"),
     *             @OA\Property(property="participants", type="integer", minimum=1, example=2)
     *         )
     *     ),
     *     @OA\Response(response=201, description="Booking created"),
     *     @OA\Response(response=400, description="Invalid booking data"),
     *     @OA\Response(response=401, description="Authentication required"),
     *     @OA\Response(response=500, description="Server error"),
     *     @OA\Response(response=409, description="Record conflict")
     * )
     */
    public function createBooking() {}

    /**
     * @OA\Patch(
     *     path="/api/bookings/{id}",
     *     summary="Update booking - Admin only",
     *     tags={"Bookings"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id", in="path", required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(
     *                 property="status",
     *                 type="string",
     *                 enum={"pending","confirmed","cancelled"},
     *                 example="confirmed"
     *             ),
     *             @OA\Property(property="booking_date", type="string", format="date"),
     *             @OA\Property(property="participants", type="integer", minimum=1)
     *         )
     *     ),
     *     @OA\Response(response=200, description="Booking updated"),
     *     @OA\Response(response=400, description="Invalid data"),
     *     @OA\Response(response=401, description="Authentication required"),
     *     @OA\Response(response=403, description="Admin access required"),
     *     @OA\Response(response=404, description="Booking not found"),
     *     @OA\Response(response=500, description="Server error"),
     *     @OA\Response(response=409, description="Record conflict")
     * )
     */
    public function updateBooking() {}

    /**
     * @OA\Put(
     *     path="/api/bookings/{id}",
     *     summary="Update booking - Admin only",
     *     tags={"Bookings"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id", in="path", required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(
     *                 property="status",
     *                 type="string",
     *                 enum={"pending","confirmed","cancelled"},
     *                 example="confirmed"
     *             ),
     *             @OA\Property(property="booking_date", type="string", format="date"),
     *             @OA\Property(property="participants", type="integer", minimum=1)
     *         )
     *     ),
     *     @OA\Response(response=200, description="Booking updated"),
     *     @OA\Response(response=400, description="Invalid data"),
     *     @OA\Response(response=401, description="Authentication required"),
     *     @OA\Response(response=403, description="Admin access required"),
     *     @OA\Response(response=404, description="Booking not found"),
     *     @OA\Response(response=500, description="Server error"),
     *     @OA\Response(response=409, description="Record conflict")
     * )
     */
    public function updateBookingPut() {}

    /**
     * @OA\Delete(
     *     path="/api/bookings/{id}",
     *     summary="Delete booking - Admin only",
     *     tags={"Bookings"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id", in="path", required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Booking deleted"),
     *     @OA\Response(response=401, description="Authentication required"),
     *     @OA\Response(response=403, description="Admin access required"),
     *     @OA\Response(response=404, description="Booking not found"),
     *     @OA\Response(response=500, description="Server error"),
     *     @OA\Response(response=400, description="Invalid ID or request data"),
     *     @OA\Response(response=409, description="Record is used by another record")
     * )
     */
    public function deleteBooking() {}


    // REVIEWS

    /**
     * @OA\Get(
     *     path="/api/reviews",
     *     summary="Get all reviews",
     *     tags={"Reviews"},
     *     @OA\Response(response=200, description="List of reviews"),
     *     @OA\Response(response=500, description="Server error")
     * )
     */
    public function getReviews() {}

    /**
     * @OA\Get(
     *     path="/api/reviews/{id}",
     *     summary="Get review by ID",
     *     tags={"Reviews"},
     *     @OA\Parameter(
     *         name="id", in="path", required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Review details"),
     *     @OA\Response(response=404, description="Review not found"),
     *     @OA\Response(response=500, description="Server error"),
     *     @OA\Response(response=400, description="Invalid ID or request data")
     * )
     */
    public function getReviewById() {}

    /**
     * @OA\Post(
     *     path="/api/reviews",
     *     summary="Create a review",
     *     tags={"Reviews"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"tour_id","rating"},
     *             @OA\Property(property="tour_id", type="integer", example=1),
     *             @OA\Property(property="rating", type="integer", minimum=1, maximum=5, example=5),
     *             @OA\Property(property="comment", type="string", example="Amazing adventure!")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Review created"),
     *     @OA\Response(response=400, description="Invalid review data"),
     *     @OA\Response(response=401, description="Authentication required"),
     *     @OA\Response(response=500, description="Server error"),
     *     @OA\Response(response=409, description="Record conflict")
     * )
     */
    public function createReview() {}

    /**
     * @OA\Put(
     *     path="/api/reviews/{id}",
     *     summary="Update review - Owner or Admin",
     *     tags={"Reviews"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id", in="path", required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="rating", type="integer", minimum=1, maximum=5),
     *             @OA\Property(property="comment", type="string")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Review updated"),
     *     @OA\Response(response=400, description="Invalid data"),
     *     @OA\Response(response=401, description="Authentication required"),
     *     @OA\Response(response=403, description="Access denied"),
     *     @OA\Response(response=404, description="Review not found"),
     *     @OA\Response(response=500, description="Server error"),
     *     @OA\Response(response=409, description="Record conflict")
     * )
     */
    public function updateReview() {}

    /**
     * @OA\Patch(
     *     path="/api/reviews/{id}",
     *     summary="Update review - Owner or Admin",
     *     tags={"Reviews"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id", in="path", required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="rating", type="integer", minimum=1, maximum=5),
     *             @OA\Property(property="comment", type="string")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Review updated"),
     *     @OA\Response(response=400, description="Invalid data"),
     *     @OA\Response(response=401, description="Authentication required"),
     *     @OA\Response(response=403, description="Access denied"),
     *     @OA\Response(response=404, description="Review not found"),
     *     @OA\Response(response=500, description="Server error"),
     *     @OA\Response(response=409, description="Record conflict")
     * )
     */
    public function updateReviewPatch() {}

    /**
     * @OA\Delete(
     *     path="/api/reviews/{id}",
     *     summary="Delete review - Owner or Admin",
     *     tags={"Reviews"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id", in="path", required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Review deleted"),
     *     @OA\Response(response=401, description="Authentication required"),
     *     @OA\Response(response=403, description="Access denied"),
     *     @OA\Response(response=404, description="Review not found"),
     *     @OA\Response(response=500, description="Server error"),
     *     @OA\Response(response=400, description="Invalid ID or request data"),
     *     @OA\Response(response=409, description="Record is used by another record")
     * )
     */
    public function deleteReview() {}


    // USERS

    /**
     * @OA\Get(
     *     path="/api/users",
     *     summary="Get all users - Admin only",
     *     tags={"Users"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(response=200, description="List of users without password hashes"),
     *     @OA\Response(response=401, description="Authentication required"),
     *     @OA\Response(response=403, description="Admin access required"),
     *     @OA\Response(response=500, description="Server error")
     * )
     */
    public function getUsers() {}

    /**
     * @OA\Get(
     *     path="/api/users/{id}",
     *     summary="Get user by ID - Admin only",
     *     tags={"Users"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id", in="path", required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="User details"),
     *     @OA\Response(response=401, description="Authentication required"),
     *     @OA\Response(response=403, description="Admin access required"),
     *     @OA\Response(response=404, description="User not found"),
     *     @OA\Response(response=500, description="Server error"),
     *     @OA\Response(response=400, description="Invalid ID or request data")
     * )
     */
    public function getUserById() {}

    /**
     * @OA\Post(
     *     path="/api/users",
     *     summary="Create customer account - Admin only",
     *     tags={"Users"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"full_name","email","password"},
     *             @OA\Property(property="full_name", type="string"),
     *             @OA\Property(property="email", type="string"),
     *             @OA\Property(property="password", type="string", format="password", minLength=8)
     *         )
     *     ),
     *     @OA\Response(response=201, description="User created"),
     *     @OA\Response(response=400, description="Invalid data"),
     *     @OA\Response(response=401, description="Authentication required"),
     *     @OA\Response(response=403, description="Admin access required"),
     *     @OA\Response(response=409, description="Email already registered"),
     *     @OA\Response(response=500, description="Server error")
     * )
     */
    public function createUser() {}

    /**
     * @OA\Put(
     *     path="/api/users/{id}",
     *     summary="Update user information - Admin only",
     *     description="Only full name and email can be updated.",
     *     tags={"Users"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id", in="path", required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="full_name", type="string"),
     *             @OA\Property(property="email", type="string")
     *         )
     *     ),
     *     @OA\Response(response=200, description="User updated"),
     *     @OA\Response(response=400, description="Invalid data"),
     *     @OA\Response(response=401, description="Authentication required"),
     *     @OA\Response(response=403, description="Admin access required"),
     *     @OA\Response(response=404, description="User not found"),
     *     @OA\Response(response=500, description="Server error"),
     *     @OA\Response(response=409, description="Record conflict")
     * )
     */
    public function updateUser() {}

    /**
     * @OA\Patch(
     *     path="/api/users/{id}",
     *     summary="Update user information - Admin only",
     *     description="Only full name and email can be updated.",
     *     tags={"Users"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id", in="path", required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="full_name", type="string"),
     *             @OA\Property(property="email", type="string")
     *         )
     *     ),
     *     @OA\Response(response=200, description="User updated"),
     *     @OA\Response(response=400, description="Invalid data"),
     *     @OA\Response(response=401, description="Authentication required"),
     *     @OA\Response(response=403, description="Admin access required"),
     *     @OA\Response(response=404, description="User not found"),
     *     @OA\Response(response=500, description="Server error"),
     *     @OA\Response(response=409, description="Record conflict")
     * )
     */
    public function updateUserPatch() {}

    /**
     * @OA\Delete(
     *     path="/api/users/{id}",
     *     summary="Delete user - Admin only",
     *     tags={"Users"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id", in="path", required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="User deleted"),
     *     @OA\Response(response=401, description="Authentication required"),
     *     @OA\Response(response=403, description="Admin access required"),
     *     @OA\Response(response=404, description="User not found"),
     *     @OA\Response(response=500, description="Server error"),
     *     @OA\Response(response=400, description="Invalid ID or request data"),
     *     @OA\Response(response=409, description="Record is used by another record")
     * )
     */
    public function deleteUser() {}


    // EXTERNAL WEATHER API

    /**
     * @OA\Get(
     *     path="/api/weather",
     *     summary="Get current weather in Foca",
     *     description="Retrieves current weather data from Open-Meteo external API.",
     *     tags={"Weather"},
     *     @OA\Response(response=200, description="Weather data retrieved successfully"),
     *     @OA\Response(response=503, description="External weather service is unavailable"),
     *     @OA\Response(response=500, description="Server error")
     * )
     */
    public function getWeather() {}


    // HEALTH CHECK

    /**
     * @OA\Get(
     *     path="/api/health",
     *     summary="Check backend availability",
     *     tags={"System"},
     *     @OA\Response(response=200, description="Backend is working"),
     *     @OA\Response(response=500, description="Server error")
     * )
     */
    public function healthCheck() {}
}
