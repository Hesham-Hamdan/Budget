<?php include $this->resolve("partials/_header.php"); ?>

<!-- Start Main Content Area -->
<section class="container mx-auto mt-12 p-4 bg-white shadow-md border border-gray-200 rounded">
  <!-- Page Title -->
  <h3>About Page</h3>

  <hr />

  <!-- About budget -->
  <div class="space-y-6">
    <div>
      <h4 class="text-lg font-semibold text-gray-800 mb-3">What is Budget?</h4>
      <p class="text-gray-600 leading-relaxed">
        budget is a comprehensive expense tracking application built with PHP that helps users manage their financial transactions efficiently.
        The application provides a clean, modern interface for recording, organizing, and tracking personal expenses with receipt management capabilities.
      </p>
    </div>

    <div>
      <h4 class="text-lg font-semibold text-gray-800 mb-3">Key Features</h4>
      <ul class="space-y-2 text-gray-600">
        <li class="flex items-start">
          <span class="text-green-500 mr-2">✓</span>
          <span><strong>Transaction Management:</strong> Create, edit, and delete expense transactions with detailed descriptions, amounts, and dates</span>
        </li>
        <li class="flex items-start">
          <span class="text-green-500 mr-2">✓</span>
          <span><strong>Receipt Upload:</strong> Attach and manage receipt files for each transaction with secure file storage</span>
        </li>
        <li class="flex items-start">
          <span class="text-green-500 mr-2">✓</span>
          <span><strong>Search Functionality:</strong> Quickly find transactions using description-based search</span>
        </li>
        <li class="flex items-start">
          <span class="text-green-500 mr-2">✓</span>
          <span><strong>User Authentication:</strong> Secure user registration and login system with session management</span>
        </li>
        <li class="flex items-start">
          <span class="text-green-500 mr-2">✓</span>
          <span><strong>Data Security:</strong> User-specific data isolation ensuring privacy and security</span>
        </li>
      </ul>
    </div>

    <div>
      <h4 class="text-lg font-semibold text-gray-800 mb-3">Technical Architecture</h4>
      <p class="text-gray-600 leading-relaxed mb-3">
        Built with modern PHP practices and a custom lightweight framework, Budget demonstrates clean architecture principles:
      </p>
      <ul class="space-y-1 text-gray-600">
        <li class="flex items-start">
          <span class="text-blue-500 mr-2">•</span>
          <span><strong>Custom MVC Framework:</strong> Self-built framework with routing, middleware, and dependency injection</span>
        </li>
        <li class="flex items-start">
          <span class="text-blue-500 mr-2">•</span>
          <span><strong>Database Integration:</strong> MySQL database with proper foreign key relationships and data integrity</span>
        </li>
        <li class="flex items-start">
          <span class="text-blue-500 mr-2">•</span>
          <span><strong>Input Validation:</strong> Comprehensive validation system with custom validation rules</span>
        </li>
        <li class="flex items-start">
          <span class="text-blue-500 mr-2">•</span>
          <span><strong>Template Engine:</strong> Custom template rendering system with partials and data escaping</span>
        </li>
        <li class="flex items-start">
          <span class="text-blue-500 mr-2">•</span>
          <span><strong>Security Features:</strong> CSRF protection, session management, and secure file handling</span>
        </li>
      </ul>
    </div>

    <div>
      <h4 class="text-lg font-semibold text-gray-800 mb-3">Getting Started</h4>
      <p class="text-gray-600 leading-relaxed">
        To start tracking your expenses, simply register for a new account or log in if you already have one.
        Once authenticated, you can begin adding transactions, uploading receipts, and managing your financial records
        in a secure, user-friendly environment.
      </p>
    </div>
  </div>
</section>
<!-- End Main Content Area -->

<?php include $this->resolve("partials/_footer.php"); ?>