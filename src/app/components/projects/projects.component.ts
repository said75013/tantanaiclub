import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';

@Component({
  selector: 'app-projects',
  imports: [CommonModule],
  templateUrl: './projects.component.html',
  styleUrl: './projects.component.css'
})
export class ProjectsComponent {
  projects = [
    {
      icon: '💬', title: 'Chatbot Tachelhit',
      tag: 'NLP', tagColor: 'text-purple-400 bg-purple-400/10 border-purple-400/20',
      desc: 'Assistant virtuel comprenant et répondant en langue tachelhit amazighe grâce aux LLMs.',
      techs: ['Python', 'OpenAI', 'FastAPI'],
      status: 'En cours', statusColor: 'text-blue-400',
    },
    {
      icon: '🔤', title: 'Traduction Amazighe',
      tag: 'Translation', tagColor: 'text-green-400 bg-green-400/10 border-green-400/20',
      desc: 'Outil de traduction bidirectionnel Tachelhit ↔ Arabe ↔ Français basé sur des modèles ML.',
      techs: ['TensorFlow', 'Angular', 'Spring Boot'],
      status: 'Beta', statusColor: 'text-yellow-400',
    },
    {
      icon: '🎙️', title: 'Reconnaissance Vocale',
      tag: 'Speech AI', tagColor: 'text-orange-400 bg-orange-400/10 border-orange-400/20',
      desc: 'Système de reconnaissance vocale pour la langue amazighe — premier du genre au Maroc.',
      techs: ['Whisper', 'PyTorch', 'React'],
      status: 'En cours', statusColor: 'text-blue-400',
    },
    {
      icon: '🌾', title: 'Détection Maladies Agricoles',
      tag: 'Computer Vision', tagColor: 'text-emerald-400 bg-emerald-400/10 border-emerald-400/20',
      desc: 'Analyse d\'images de cultures pour détecter les maladies et recommander des traitements.',
      techs: ['YOLOv8', 'OpenCV', 'Mobile App'],
      status: 'Terminé', statusColor: 'text-green-400',
    },
    {
      icon: '🔍', title: 'Recherche Personnes Disparues',
      tag: 'Face Recognition', tagColor: 'text-red-400 bg-red-400/10 border-red-400/20',
      desc: 'Système de reconnaissance faciale pour aider à retrouver des personnes disparues au Sahara.',
      techs: ['DeepFace', 'PostgreSQL', 'Angular'],
      status: 'En cours', statusColor: 'text-blue-400',
    },
    {
      icon: '🏪', title: 'Commerce Intelligent',
      tag: 'Business AI', tagColor: 'text-amber-400 bg-amber-400/10 border-amber-400/20',
      desc: 'Gestion intelligente des commerces locaux : stocks, prédiction demande, analytiques.',
      techs: ['Python', 'ML', 'Dashboard'],
      status: 'Planifié', statusColor: 'text-gray-400',
    },
  ];
}