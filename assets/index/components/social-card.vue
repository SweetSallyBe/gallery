<template>
  <li class="flex items-center">
    <a class="lg:text-white lg:hover:text-gray-300 text-gray-800 px-3 py-4 lg:py-2 flex items-center text-xs uppercase font-bold"
       :href="social.url"><i :class="'lg:text-gray-300 text-gray-500 fab text-lg leading-lg ' + social.icon "></i>
      <span class="lg:hidden inline-block ml-2" v-text="social.text"></span></a>
  </li>
</template>
<script>
export default {
  name: 'SocialCard',
  props: {
    social: {
      type: Object,
      required: true,
    }
  }
}
</script>