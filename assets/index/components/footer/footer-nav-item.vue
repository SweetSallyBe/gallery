<template>
  <li>
    <a class="text-gray-700 hover:text-gray-900 font-semibold block pb-2 text-sm" :href="url.url">{{ url.text }}</a>
  </li>
</template>
<script>
export default {
  name: 'FooterNavItem',
  props: {
    url: {
      type: Object,
      required: true,
    }
  }
}
</script>