import React, { useState } from 'react';
import { Mail, Phone, MapPin, Clock, CheckCircle2 } from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle } from '../components/ui/card';
import { Input } from '../components/ui/input';
import { Textarea } from '../components/ui/textarea';
import { Label } from '../components/ui/label';
import { Button } from '../components/ui/button';
import Header from '../components/Header';
import Footer from '../components/Footer';
import { contactData } from '../mockData';

const ContactPage = () => {
  const [formData, setFormData] = useState({
    name: '',
    email: '',
    phone: '',
    company: '',
    subject: '',
    message: ''
  });
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [submitSuccess, setSubmitSuccess] = useState(false);

  const handleInputChange = (e) => {
    const { name, value } = e.target;
    setFormData(prev => ({ ...prev, [name]: value }));
  };

  const handleSubmit = (e) => {
    e.preventDefault();
    setIsSubmitting(true);
    
    // Mock submission
    setTimeout(() => {
      setIsSubmitting(false);
      setSubmitSuccess(true);
      setFormData({
        name: '',
        email: '',
        phone: '',
        company: '',
        subject: '',
        message: ''
      });
      
      setTimeout(() => setSubmitSuccess(false), 5000);
    }, 1500);
  };

  return (
    <div className="min-h-screen bg-gray-900">
      <Header />

      {/* Hero Section */}
      <section className="relative h-80 mt-20 bg-gradient-to-r from-emerald-900 to-emerald-700">
        <div className="relative h-full container mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
          <div className="max-w-3xl">
            <h1 className="text-5xl md:text-6xl font-bold text-white mb-4">
              {contactData.title}
            </h1>
            <p className="text-xl text-emerald-100">
              {contactData.subtitle}
            </p>
          </div>
        </div>
      </section>

      {/* Contact Info Cards */}
      <section className="py-20 bg-gray-800">
        <div className="container mx-auto px-4 sm:px-6 lg:px-8">
          <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
            <Card className="bg-gray-900 border-gray-700 hover:border-emerald-600 transition-all">
              <CardContent className="p-6">
                <div className="w-14 h-14 bg-emerald-600/20 rounded-lg flex items-center justify-center mb-4">
                  <MapPin className="h-7 w-7 text-emerald-400" />
                </div>
                <h3 className="font-bold text-white text-lg mb-2">{contactData.headquarters.title}</h3>
                <p className="text-gray-400">{contactData.headquarters.address}</p>
              </CardContent>
            </Card>

            <Card className="bg-gray-900 border-gray-700 hover:border-emerald-600 transition-all">
              <CardContent className="p-6">
                <div className="w-14 h-14 bg-emerald-600/20 rounded-lg flex items-center justify-center mb-4">
                  <Phone className="h-7 w-7 text-emerald-400" />
                </div>
                <h3 className="font-bold text-white text-lg mb-2">Phone</h3>
                <p className="text-gray-400">{contactData.phone}</p>
              </CardContent>
            </Card>

            <Card className="bg-gray-900 border-gray-700 hover:border-emerald-600 transition-all">
              <CardContent className="p-6">
                <div className="w-14 h-14 bg-emerald-600/20 rounded-lg flex items-center justify-center mb-4">
                  <Mail className="h-7 w-7 text-emerald-400" />
                </div>
                <h3 className="font-bold text-white text-lg mb-2">Email</h3>
                <p className="text-gray-400">{contactData.email}</p>
              </CardContent>
            </Card>

            <Card className="bg-gray-900 border-gray-700 hover:border-emerald-600 transition-all">
              <CardContent className="p-6">
                <div className="w-14 h-14 bg-emerald-600/20 rounded-lg flex items-center justify-center mb-4">
                  <Clock className="h-7 w-7 text-emerald-400" />
                </div>
                <h3 className="font-bold text-white text-lg mb-2">Working Hours</h3>
                <p className="text-gray-400">{contactData.workingHours}</p>
              </CardContent>
            </Card>
          </div>

          {/* Contact Form */}
          <div className="max-w-4xl mx-auto">
            <Card className="bg-gray-900 border-gray-700">
              <CardHeader>
                <CardTitle className="text-3xl text-white">Send us a Message</CardTitle>
                <p className="text-gray-400 mt-2">Fill out the form below and we'll get back to you as soon as possible</p>
              </CardHeader>
              <CardContent>
                <form onSubmit={handleSubmit} className="space-y-6">
                  <div className="grid md:grid-cols-2 gap-6">
                    <div>
                      <Label htmlFor="name" className="text-white">Full Name *</Label>
                      <Input 
                        id="name"
                        name="name"
                        value={formData.name}
                        onChange={handleInputChange}
                        required
                        className="mt-2 bg-gray-800 border-gray-700 text-white focus:border-emerald-600"
                        placeholder="John Doe"
                      />
                    </div>
                    
                    <div>
                      <Label htmlFor="email" className="text-white">Email Address *</Label>
                      <Input 
                        id="email"
                        name="email"
                        type="email"
                        value={formData.email}
                        onChange={handleInputChange}
                        required
                        className="mt-2 bg-gray-800 border-gray-700 text-white focus:border-emerald-600"
                        placeholder="john@company.com"
                      />
                    </div>
                  </div>

                  <div className="grid md:grid-cols-2 gap-6">
                    <div>
                      <Label htmlFor="phone" className="text-white">Phone Number</Label>
                      <Input 
                        id="phone"
                        name="phone"
                        type="tel"
                        value={formData.phone}
                        onChange={handleInputChange}
                        className="mt-2 bg-gray-800 border-gray-700 text-white focus:border-emerald-600"
                        placeholder="+971 XX XXX XXXX"
                      />
                    </div>
                    
                    <div>
                      <Label htmlFor="company" className="text-white">Company Name</Label>
                      <Input 
                        id="company"
                        name="company"
                        value={formData.company}
                        onChange={handleInputChange}
                        className="mt-2 bg-gray-800 border-gray-700 text-white focus:border-emerald-600"
                        placeholder="Your Company"
                      />
                    </div>
                  </div>
                  
                  <div>
                    <Label htmlFor="subject" className="text-white">Subject *</Label>
                    <Input 
                      id="subject"
                      name="subject"
                      value={formData.subject}
                      onChange={handleInputChange}
                      required
                      className="mt-2 bg-gray-800 border-gray-700 text-white focus:border-emerald-600"
                      placeholder="How can we help you?"
                    />
                  </div>
                  
                  <div>
                    <Label htmlFor="message" className="text-white">Message *</Label>
                    <Textarea 
                      id="message"
                      name="message"
                      value={formData.message}
                      onChange={handleInputChange}
                      required
                      className="mt-2 bg-gray-800 border-gray-700 text-white focus:border-emerald-600"
                      rows={6}
                      placeholder="Tell us more about your requirements..."
                    />
                  </div>
                  
                  {submitSuccess && (
                    <div className="flex items-center space-x-2 text-emerald-400 bg-emerald-900/30 p-4 rounded-lg border border-emerald-700">
                      <CheckCircle2 className="h-5 w-5" />
                      <span className="font-medium">Message sent successfully! We'll get back to you soon.</span>
                    </div>
                  )}
                  
                  <Button 
                    type="submit" 
                    className="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-6 text-lg"
                    disabled={isSubmitting}
                  >
                    {isSubmitting ? 'Sending...' : 'Send Message'}
                  </Button>
                </form>
              </CardContent>
            </Card>
          </div>
        </div>
      </section>

      {/* Map Section - Placeholder */}
      <section className="py-20 bg-gray-900">
        <div className="container mx-auto px-4 sm:px-6 lg:px-8">
          <div className="max-w-6xl mx-auto">
            <h2 className="text-3xl font-bold text-white mb-8 text-center">Find Us</h2>
            <div className="bg-gray-800 border border-gray-700 rounded-lg overflow-hidden h-96 flex items-center justify-center">
              <div className="text-center">
                <MapPin className="h-16 w-16 text-emerald-400 mx-auto mb-4" />
                <p className="text-xl text-white font-semibold mb-2">{contactData.headquarters.title}</p>
                <p className="text-gray-400">{contactData.headquarters.address}</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <Footer />
    </div>
  );
};

export default ContactPage;
