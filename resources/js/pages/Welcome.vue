<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

interface Project {
    id: number;
    title: string;
    description: string;
    technologies: string | null;
    image: string | null;
    project_url: string | null;
}

defineProps<{
    projects: Project[];
}>();
</script>

<template>
    <Head title="My Portfolio | Angelica Lomarda" />

    <!-- Home -->
    <section id="home" class="intro">
        <div class="intro-top">
            <img
                src="/images/70a9165d-422e-4e54-9743-fc8d50296a34.jpg"
                alt="Profile photo"
            >

            <div class="intro-info">
                <h1>Angelica Lomarda</h1>
                <p>
                    Hello! I am Angelica Lomarda, an Information Systems student
                    currently learning technology, web development, and acquiring
                    new skills on the way.
                </p>
            </div>
        </div>

        <p class="tagline">
            Future Web Developer | Learning and Growing Through Technology
        </p>

        <a href="#about" class="learn-more">Learn More</a>
    </section>

    <!-- About -->
    <section id="about" class="about">
        <h2>About Me</h2>

        <p>
            I am an Information Systems student who is interested in
            technology and web development. I enjoy learning new things
            and improving my skills through practice and experience.
        </p>

        <div class="about-columns">
            <div class="about-column">
                <h3>My Hobbies and Interests</h3>
                <ul>
                    <li>Learning about technology</li>
                    <li>Web development</li>
                    <li>Watching anime and cartoons</li>
                    <li>Listening to K-pop</li>
                </ul>
            </div>

            <div class="about-column">
                <h3>My Goals</h3>
                <p>
                    My goal is to improve my programming and web development skills
                    and become a successful web developer in the future.
                </p>
            </div>
        </div>

        <h3>My Academic Background</h3>
        <p>
            I am currently studying Information Systems. Through my studies,
            I am learning about programming, databases, web development,
            business-related topics, and other areas of information technology.
        </p>
    </section>

    <!-- Skills -->
    <section id="skills" class="skills">
        <h2>My Skills</h2>

        <div class="skills-container">
            <div class="skill-card">
                <h3>HTML</h3>
                <p>Creating and organizing the structure of web pages.</p>
            </div>

            <div class="skill-card">
                <h3>CSS</h3>
                <p>Designing and styling websites to make them look better (in progress).</p>
            </div>

            <div class="skill-card">
                <h3>JavaScript</h3>
                <p>Learning how to add interaction and functionality to websites (in progress).</p>
            </div>

            <div class="skill-card">
                <h3>C Programming</h3>
                <p>Developing programming skills using the C language.</p>
            </div>

            <div class="skill-card">
                <h3>Database Management</h3>
                <p>Learning how to create, manage, and work with databases.</p>
            </div>

            <div class="skill-card">
                <h3>Business Knowledge</h3>
                <p>Learning business concepts and how technology supports businesses.</p>
            </div>
        </div>
    </section>

    <!-- Projects -->
    <section id="projects" class="projects">
        <h2>My Projects</h2>

        <p class="projects-intro">
            Here are some projects related to my learning journey.
        </p>

        <div class="projects-container">
            <div
            v-for="project in projects"
            :key="project.id"
            class="project-card"
            >
                <img
                    v-if="project.image"
                    :src="project.image"
                    :alt="project.title"
                >

                <div class="project-content">
                    <h3>{{ project.title }}</h3>

                    <p>{{ project.description }}</p>

                    <p v-if="project.technologies">
                        <strong>Technologies:</strong>
                        {{ project.technologies }}
                    </p>

                    <a
                        v-if="project.project_url"
                        :href="project.project_url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="project-link"
                    >
                        View Project
                    </a>
                </div>
            </div>

            <p v-if="projects.length === 0">
            No projects have been added yet.
            </p>
        </div>
    </section>

    <!-- Education and Experience -->
    <section id="experience" class="experience">
        <h2>Education and Experience</h2>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Details</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>Education</td>
                        <td>Bachelor of Science in Information Systems</td>
                        <td>Currently Studying</td>
                    </tr>

                    <tr>
                        <td>Web Development</td>
                        <td>Learning HTML and CSS</td>
                        <td>In Progress</td>
                    </tr>

                    <tr>
                        <td>Programming</td>
                        <td>Practicing C Programming</td>
                        <td>In Progress</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Navigation -->
    <nav class="navbar">
        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#skills">Skills</a></li>
            <li><a href="#projects">Projects</a></li>
            <li><a href="#experience">Experience</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>

        <!-- Contact -->
    	<section id="contact" class="contact">
        	<h2>Contact Me</h2>
        	<p>Feel free to send me a message.</p>

        	<div v-if="$page.props.flash?.success" class="success-message">
            		{{ $page.props.flash.success }}
        	</div>

        	<form class="contact-form" action="/contact" method="POST">
            		<input
    				type="hidden"
    				name="_token"
    				:value="document.querySelector('meta[name=csrf-token]')?.getAttribute('content')"
			>

            		<label for="name">Full Name</label>
            		<input
                		type="text"
                		id="name"
                		name="name"
                		placeholder="Enter your name"
                		required
            		>

            		<label for="email">Email Address</label>
            		<input
                		type="email"
                		id="email"
                		name="email"
                		placeholder="Enter your email"
                		required
            		>

            		<label for="subject">Subject</label>
            		<input
                		type="text"
                		id="subject"
                		name="subject"
                		placeholder="Enter the subject"
                		required
            		>

            		<label for="message">Message</label>
            		<textarea
                		id="message"
                		name="message"
                		rows="6"
                		placeholder="Write your message"
                		required
            		></textarea>

            		<button type="submit">Send Message</button>
        	</form>
    	</section>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2026 Angelica Lomarda. All rights reserved.</p>
        <a href="#home">Back to Top</a>
    </footer>
</template>