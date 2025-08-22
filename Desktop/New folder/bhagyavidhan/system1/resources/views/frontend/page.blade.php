<!-- resources/views/frontend/page.blade.php (NEW) -->
@extends('layouts.app')
@section('title', $page->title)
<style>

/* Body Styling */
body {
  font-family: 'Arial', sans-serif;
  background-color: #f7f7f7;
  color: #333;
  line-height: 1.6;
  padding: 20px;
}

/* Main Container for the Page */
.about-us-section {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
  background-color: #ffffff;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  border-radius: 8px;
}

/* Header Section */
h2 {
  text-align: center;
  font-size: 2.5rem;
  font-weight: 700;
  color: #2c3e50;
  margin-bottom: 20px;
}

/* Content Section */
.content {
  margin: 0 auto;
  max-width: 900px;
  text-align: left;
  line-height: 1.8;
}

/* Paragraph Styling */
p {
  font-size: 1.125rem;
  color: #555;
  margin-bottom: 1.5rem;
  text-align: justify;
}

/* Emphasis on Specific Words */
span.font-semibold {
  font-weight: bold;
  color: #2980b9; /* Blue accent */
}

/* Subheading Styles */
h3 {
  font-size: 2rem;
  font-weight: 600;
  color: #34495e;
  margin-top: 2rem;
  margin-bottom: 1rem;
}

/* Lists Styles */
ul.list-disc {
  padding-left: 20px;
  margin-bottom: 1.5rem;
}

ul.list-inside li {
  font-size: 1.125rem;
  color: #555;
}

/* Margin for Bullet Lists Items */
ul.space-y-1 li {
  margin-bottom: 8px;
}

/* Call to Action Section */
.call-to-action {
  text-align: center;
  margin-top: 2rem;
}

.call-to-action h4 {
  font-size: 1.5rem;
  font-weight: 600;
  color: #2980b9;
  margin-bottom: 10px;
}

.call-to-action p {
  font-size: 1.125rem;
  font-weight: bold;
  color: #2ecc71;
}

/* Margin Bottom for Specific Sections */
.mb-10 {
  margin-bottom: 2.5rem;
}

.mb-6 {
  margin-bottom: 1.5rem;
}

/* Responsive Styles for Smaller Screens */
@media (max-width: 768px) {
  body {
    padding: 10px;
  }

  .about-us-section {
    padding: 15px;
  }

  .content {
    max-width: 100%;
  }

  h2 {
    font-size: 2rem;
  }

  p {
    font-size: 1rem;
  }

  ul.list-disc {
    padding-left: 18px;
  }

  .call-to-action h4 {
    font-size: 1.25rem;
  }

  .call-to-action p {
    font-size: 1rem;
  }
}

body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background-color: #fff;
  margin: 0;
  padding: 0;
  line-height: 1.6;
}

.privacy-policy-wrapper {
  max-width: 800px;
  margin: 40px auto;
  padding: 0 20px;
  color: #222;
}

.privacy-policy-wrapper h1 {
  font-size: 32px;
  font-weight: 700;
  text-align: left;
  margin-bottom: 20px;
}

.privacy-policy-wrapper h3 {
  font-size: 20px;
  font-weight: 600;
  margin-top: 30px;
  margin-bottom: 10px;
}

.privacy-policy-wrapper p {
  font-size: 16px;
  margin-bottom: 15px;
}

.privacy-policy-wrapper ul {
  list-style-type: disc;
  padding-left: 20px;
  margin-bottom: 20px;
}

.privacy-policy-wrapper li {
  margin-bottom: 8px;
}

.privacy-policy-wrapper a {
  color: #0066cc;
  text-decoration: none;
}

.privacy-policy-wrapper a:hover {
  text-decoration: underline;
}






</style>
@section('content')
            {!! $page->content !!}
@endsection
