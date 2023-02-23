<template>
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap">
      <div class="w-full lg:w-6/12 px-4">
        <h4 class="text-3xl font-semibold">Please contact or follow us</h4>
        <h5 class="text-lg mt-0 mb-2 text-gray-700">
          Find us on any of these platforms.
        </h5>
        <div class="mt-6">
          <socials />
        </div>
      </div>
      <div class="w-full lg:w-6/12 px-4">
        <div class="flex flex-wrap items-top mb-6">
          <footer-nav
              v-for="link in links"
              :link="link"
          />
        </div>
      </div>
    </div>
    <hr class="my-6 border-gray-400"/>
    <div
        class="flex flex-wrap items-center md:justify-between justify-center"
    >
      <div class="w-full md:w-4/12 px-4 mx-auto text-center">
        <div class="text-sm text-gray-600 font-semibold py-1">
          <a href="https://www.sweetsally.be" class="text-gray-600 hover:text-gray-900">Copyright 2023 - Sweet Sally</a>.
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Socials from "@/index/components/socials";
import FooterNav from "@/index/components/footer/footer-nav";

export default {
  name: 'Footer',
  components: {FooterNav, Socials},
  data() {
    return {
      links: [
        {
          text: 'Usefull links',
          urls: [
            {text: 'About us', url: '#'},
            {text: 'Blog', url: '#'},
            {text: 'Github', url: '#'},
            {text: 'Free products', url: '#'},
          ]
        },
        {
          text: 'Other Resources',
          urls: [
            {text: 'About usje', url: '#'},
            {text: 'Blogje', url: '#'},
            {text: 'Githubje', url: '#'},
            {text: 'Free productsjes', url: '#'},
          ]
        },
      ],
    }
  }
}
</script>