<script setup>
/**
 * AskParkSafeView — Dedicated Multi-Language & Voice-Enabled AI Parking Chatbot
 * Uses the redesigned ParkSafeChatInterface while preserving global Header/Footer.
 */
import { useRouter } from 'vue-router'
import ParkSafeChatInterface from '../components/chat/ParkSafeChatInterface.vue'

const router = useRouter()

function handleSwitchTab(tab) {
  if (tab === 'direct') {
    router.push('/')
  }
}
</script>

<template>
  <div class="ask-parksafe-page">
    <ParkSafeChatInterface
      :show-tabs="true"
      active-tab="ai"
      direct-tab-label="Back to Home"
      :transparent-shell="true"
      @switch-tab="handleSwitchTab"
    />
  </div>
</template>

<style scoped>
.ask-parksafe-page {
  width: 100%;
  max-width: 1120px;
  margin: 0 auto;
  min-height: calc(100vh - 140px);
  padding: 20px 16px 36px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: transparent;
}
</style>
