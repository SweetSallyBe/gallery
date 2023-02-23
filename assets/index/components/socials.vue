<template>
  <ul class="flex flex-col lg:flex-row list-none lg:ml-auto">
    <social-card v-for="social in socials" :social="social"/>
<!--    <li class="flex items-center">-->
<!--      <button-->
<!--          class="bg-white text-gray-800 active:bg-gray-100 text-xs font-bold uppercase px-4 py-2 rounded shadow hover:shadow-md outline-none focus:outline-none lg:mr-1 lg:mb-0 ml-3 mb-3"-->
<!--          type="button" style="transition: all 0.15s ease 0s;">-->
<!--        <i class="fas fa-arrow-alt-circle-down"></i> Register-->
<!--      </button>-->
<!--    </li>-->
  </ul>
</template>
<script>
import SocialCard from "@/index/components/social-card";

export default {
  name: 'Socials',
  components: {SocialCard},
  data() {
    return {
      socials: [
        {text: 'facebook', icon: 'fa-facebook', url: '#'},
        {text: 'twitter', icon: 'fa-twitter', url: '#'},
        {text: 'instagram', icon: 'fa-instagram', url: '#'},
      ],
    }
  }
}
</script>