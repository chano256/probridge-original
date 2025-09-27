<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('universities', function (Blueprint $table) {
            $table->string("vision")->default(fake()->randomElement(
                [
                    "Enhance Global Citizenship",
                    "Promote Lifelong Learning",
                    "Foster Research and Innovation",
                    "Commit to Social Responsibility"
                ]
            ));
            $table->string("mission")->default(fake()->randomElement(
                [
                    "Encourage students and community members to engage in continuous education beyond traditional degree programs.",
                    "Engage with local communities to address social issues and promote equity",
                    " Prepare students to be responsible global citizens who understand diverse cultures and perspectives.",
                    "Advance knowledge through research and innovation, addressing global challenges."
                ]
            ));
            $table->string("about_us", 1000)->default(
                " We are committed to fostering an inclusive and dynamic learning environment that empowers students to reach ".
                " their full potential. Established in 1991, our university combines a rich heritage of academic excellence with ".
                " cutting-edge research and innovation. We offer a diverse range of undergraduate and graduate programs designed to ".
                " equip students with the skills and knowledge needed to thrive in a rapidly changing world. Our dedicated faculty,".
                " state-of-the-art facilities, and vibrant campus community provide a supportive atmosphere where creativity and ".
                " critical thinking flourish. We believe in the transformative power of education and strive to inspire our students ".
                " to become thoughtful leaders and engaged citizens, ready to make a positive impact on society."
            );
            //
        });

        Schema::table('high_schools', function (Blueprint $table) {
            $table->string("vision")->default(fake()->randomElement(
                [
                    "Cultivate Critical Thinking and Problem-Solving Skills",
                    "Promote Inclusivity and Diversity",
                    "Encourage Community Engagement and Service Learning",
                    "Prepare Students for Future Careers"
                ]
            ));
            $table->string("mission")->default(fake()->randomElement(
                [
                    " Inspire students to connect with their communities and contribute positively through service.",
                    " Create a welcoming environment that values diversity and fosters respect among students from various backgrounds.",
                    " Equip students with the ability to analyze information, think critically, and solve complex problems.",
                    " Provide students with the skills and experiences needed to succeed in their chosen careers."
                ]
            ));
            $table->string("about_us", 1000)->default(
                " We are dedicated to nurturing the minds and spirits of our students in a supportive and engaging learning environment.".
                " Founded in 2002, our institution prides itself on a rich tradition of academic excellence, innovation, and ".
                " community involvement. We offer a diverse curriculum that encourages critical thinking, creativity, and collaboration,".
                " preparing students for the challenges of the future. Our passionate educators are committed to fostering a culture".
                " of inclusivity and respect, ensuring that every student feels valued and empowered. Through a variety of ".
                " extracurricular activities, community service opportunities, and personalized guidance, we inspire our students ".
                " to become responsible leaders and engaged citizens, ready to make a positive impact in their communities and beyond."
            );
            //
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('universities', function (Blueprint $table) {
            $table->dropColumn("about_us");
            $table->dropColumn("mission");
            $table->dropColumn("vision");
        });

        Schema::table('high_schools', function (Blueprint $table) {
            $table->dropColumn("about_us");
            $table->dropColumn("mission");
            $table->dropColumn("vision");
        });
    }
};
