<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

defineProps<{
    projects: {
        id: number;
        title: string;
        description: string;
        category: string;
        tools: string | null;
        project_url: string | null;
        image: string | null;
    }[];
}>();
</script>

<template>
    <Head title="Lyndy's Portfolio">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bitter:ital,wght@0,100..900;1,100..900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" />
        <link rel="stylesheet" href="/css/portfolio.css" />
    </Head>

    <div class="portfolio">
    <nav id="navbar">
        <ul>
            <li><a href="#home">home</a></li>
            <li><a href="#aboutme">about</a></li>
            <li><a href="#card-cont">skills</a></li>
            <li><a href="#project-sec">projects</a></li>
            <li><a href="#ee-sect">experience</a></li>
            <li><a href="#contact">contact</a></li>
        </ul>
    </nav>


    <div id="home">
        <div class="inside">
            <p>Hi! I'm </p>
            <h1>Lyndy Fe B. Salise</h1>
            <p>A passionate Graphic Designer from the Philippines!</p>        
        </div>

        <div class="inside">
            <img src="/images/profile.png" alt="my profile" width="250">
        </div>
    </div>
    <div id="intro">
        <div class="intros">
            <p>An organized, flexible, and hard-working person with strong technical skills. <br>
                Aiming to become a graphic artist and a web developer.
            </p>
        </div>

        <div class="intros">
            <h3>Where Creativity Meets Technology!</h3>
        </div>

        <div class="intros">
            <button><a href="#aboutme">Learn More</a></button>
        </div>
        
    </div>
    

    <section id="aboutme">
        <h1>A Bit About Me</h1>

        <div class="bio">
            <div class="one">
                <p>
                    An aspiring graphic designer, creative, and imaginative daydreamer.
                    I love making my ideas into digital arts, explore different color pallets and different tools.
                    I enjoy crafting designs and creating deeper meaning behind it. 
                    I hope to keep doing this passion while continuously improving my skills.
                </p> 
            </div>

            <div class="two">
                <h2>🎓 My Education</h2>
                <ul><li>
                    <strong>Bachelor of Science in Information Technology</strong>  <br> 
                    Caraga State University</li>
                </ul>
            </div>
        </div>

        <div class="hi">
            <h3>Hobbies & Interests</h3>
                  
            <div class="cont">
                <div class="yea">
                    <div class="basta">🎤 Singing</div>
                    <div class="basta">💃 Dancing</div>
                    <div class="basta">📖 Reading</div>
                    <div class="basta">🎨 Designing</div>
                </div>
                <div class="yea">
                    <div class="basta">💤 Sleeping</div>
                    <div class="basta">💭 Daydreaming</div>
                    <div class="basta">✒️ Writing</div>
                </div>
                <div class="yea">
                    <div class="basta">🎧 Listening to Music</div>
                    <div class="basta">🥋 Martial Arts</div>
                    <div class="basta">📺 Watching Anime</div>
                    <div class="basta">🎬 Watching Movies</div>
                    <div class="basta">🧩 Solving Puzzles</div> 
                </div>

            </div>            
        </div>

        <div id="goal">
            <div class="list1">
                <ul>
                    <li>Improve my graphic design skills and explore different design styles.</li>
                    <li>Create designs that are creative, meaningful, and visually appealing.</li>
                    <li>Gain more experience by working on real-world projects.</li>
                </ul>
            </div>

            <h3>My<br>Goals</h3>

            <div class="list2">
                <ul>
                    <li>Learn new tools and techniques to improve my work.</li>
                    <li>Build a strong portfolio that reflects my creativity and skills.</li>
                    <li>Become a graphic designer and turn my passion into a career.</li>
                </ul>
            </div>
            
        </div>
        
    </section>


    <section id="card-cont">
      
        <div class="card">
            <h1>My Skills</h1>

            <div class="card-cont">
                <div class="cards">
                    <div><img src="/images/graphic-design.jpg" ></div>
                    <div>
                        <h3>Graphic<br>Designing</h3>
                        <p>Creating clean and creative designs that communicate ideas clearly.</p>
                    </div>
                </div>

                <div class="cards">
                    <div><img src="/images/visual-design.jpg" ></div>
                    <div>
                        <h3>Visual<br>Design</h3>
                        <p>Using colors, shapes, fonts, and layouts to create appealing visuals.</p>
                    </div>
                </div>

                <div class="cards">
                    <div><img src="/images/layout.jpg" ></div>
                    <div>
                        <h3>Layout<br>Designing</h3>
                        <p>Arranging text, images, and elements to create a balanced and organized design.</p>
                    </div>
                </div>

                <div class="cards">
                    <div><img src="/images/photo-edit.jpg"></div>
                    <div>
                        <h3>Photo<br>Editing</h3>
                        <p>Enhancing and editing images to improve their overall appearance.</p>
                    </div>
                </div>

                <div class="cards">
                    <div><img src="/images/typography.jpg" ></div>
                    <div>
                        <h3>Typography</h3><br>
                        <p>Choosing and arranging fonts to make designs clear and visually balanced.</p>
                    </div>
                </div>

                <div class="cards">
                    <div><img src="/images/creativity.jpg" ></div>
                    <div>
                        <h3>Creativity</h3><br>
                        <p>Developing fresh ideas and finding creative ways to bring concepts to life.</p>
                    </div>
                </div>
            
            </div> 
            
        </div>
    </section>


    <section id="project-sec">
        <h1>My Projects</h1>

        <div class="project-cont">
            <div v-for="project in projects" :key="project.id" class="project">
                <div><h4>{{ project.title }}</h4></div>
                <div class="content">
                    <img v-if="project.image" :src="project.image" :alt="project.title">
                    <p>{{ project.description }}</p>
                    <p><i>Category:</i> {{ project.category }}</p>
                    <p v-if="project.tools"><i>Tech/Tools:</i> {{ project.tools }}</p>
                    <button v-if="project.project_url"><a :href="project.project_url" target="_blank">View project</a></button>
                </div>
            </div>
            <p v-if="projects.length === 0">No projects yet.</p>
        </div>
    </section>


    <section id="ee-sect">
        <h1>My Education and Experience</h1>

        <div id="educ">
            <table><tbody>
                <tr>
                    <th>year</th>
                    <th>level</th>
                    <th>institute</th>
                </tr>
                <tr>
                    <td>2012 - 2018</td>
                    <td>elementary school</td>
                    <td>San Francisco Pilot Central Elementary School</td>
                </tr>
                <tr>
                    <td>2018 - 2024</td>
                    <td>secondary school</td>
                    <td>Agusan del Sur National high School</td>
                </tr>
                <tr>
                    <td>2024 - 2028</td>
                    <td>tertiary</td>
                    <td>Caraga State University</td>
                </tr>
            </tbody></table>
        </div>
        
        <div id="exper">
            <table><tbody>
                <tr>
                    <th>year</th>
                    <th>certification</th>
                    <th>institute</th>
                </tr>
                <tr>
                    <td>2024</td>
                    <td>on-the-job training</td>
                    <td>Department of Agrarian Reform (DAR)</td>
                </tr>
                <tr>
                    <td>2026</td>
                    <td>Canva Essentials</td>
                    <td>Canva Design School</td>
                </tr>
                <tr>
                    <td>2026</td>
                    <td>Meet Canva's Visual Suite</td>
                    <td>Canva Design School</td>
                </tr>
                <tr>
                    <td>2026</td>
                    <td>Introduction to Cybersecurity</td>
                    <td>Cisco Networking Academy</td>
                </tr>
                <tr>
                    <td>2026</td>
                    <td>Networking Basics</td>
                    <td>Cisco Networking Academy</td>
                </tr>
            </tbody></table>
        </div>

        <div class="badges">
            <img src="/images/badge-canva-essentials.png" alt="canva essential badge">
            <img src="/images/badge-visual-suite.png" alt="canva visual suite badge">
            <img src="/images/badge-cybersecurity.png" alt="intro to cybersecurity badge">
            <img src="/images/badge-networking.png" alt="networking basics badge">
        </div>
    </section>


    <section id="contact"> 
        <div><h1>Connect with Me</h1></div>
        <div class="form">
            <form @submit.prevent>
                <div class="info">
                    <div>
                        <label for="name">Name:</label> 
                        <input type="text" id="name" placeholder=" fullname"> 
                    </div>
                    <div>     
                        <label for="subject">Subject:</label>
                        <input type="text" id="subject" placeholder=" subject"> 
                    </div>
                    <div>
                        <label for="email">Email:</label>
                        <input type="email" id="email" placeholder=" active email">
                    </div>
                    <div class="mess">
                        <label for="message">Message:</label> 
                        <textarea name="message" id="message" placeholder=" your message"></textarea>
                    </div>
                    <div class="send">
                        <button type="submit">submit</button>
                    </div>
                </div>

            </form>

        </div>
    </section>
    </div>
</template>
