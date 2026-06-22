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
      icon: '🏪', title: 'Commerce Intelligent',
      tag: 'Business AI', tagColor: 'text-amber-700 bg-amber-50 border-amber-200',
      desc: 'Gestion intelligente des commerces locaux : stocks, prédiction de la demande, tableaux de bord analytiques.',
      techs: ['Python', 'ML', 'Dashboard'],
      status: 'En cours', statusColor: 'text-blue-600',
    },
    {
      icon: '🎙️', title: 'Reconnaissance Vocale Amazighe',
      tag: 'Speech AI', tagColor: 'text-amber-700 bg-amber-50 border-amber-200',
      desc: 'Système de reconnaissance vocale pour la langue amazighe — premier du genre au Maroc.',
      techs: ['Whisper', 'PyTorch', 'React'],
      status: 'En cours', statusColor: 'text-blue-600',
    },
    {
      icon: '🌾', title: 'Détection Maladies Agricoles',
      tag: 'Computer Vision', tagColor: 'text-amber-700 bg-amber-50 border-amber-200',
      desc: 'Analyse d\'images de cultures pour détecter les maladies et recommander des traitements adaptés.',
      techs: ['YOLOv8', 'OpenCV', 'Mobile App'],
      status: 'Terminé', statusColor: 'text-green-600',
    },
    {
      icon: '🔍', title: 'Recherche Personnes Disparues',
      tag: 'Face Recognition', tagColor: 'text-amber-700 bg-amber-50 border-amber-200',
      desc: 'Système de reconnaissance faciale pour aider à retrouver des personnes disparues dans la région du Sahara.',
      techs: ['DeepFace', 'PostgreSQL', 'Angular'],
      status: 'En cours', statusColor: 'text-blue-600',
    },
    {
      icon: '🔤', title: 'Traduction Amazighe',
      tag: 'Translation', tagColor: 'text-amber-700 bg-amber-50 border-amber-200',
      desc: 'Outil de traduction bidirectionnel Tachelhit ↔ Français basé sur des modèles de Machine Learning.',
      techs: ['TensorFlow', 'Angular', 'Spring Boot'],
      status: 'Beta', statusColor: 'text-amber-600',
    },
  ];
}
